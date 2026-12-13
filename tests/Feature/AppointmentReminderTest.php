<?php

namespace Tests\Feature;

use App\Jobs\SendAppointmentReminder;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Mail\Events\MessageSending;
use Illuminate\Mail\Transport\ArrayTransport;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\DataProvider;
use RuntimeException;
use Tests\TestCase;

class AppointmentReminderTest extends TestCase
{
    use RefreshDatabase;

    private Appointment $appointment;

    private ArrayTransport $outbox;

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo(today()->setTime(9, 0));
        $patient = Patient::create([
            'full_name' => 'Example Patient', 'national_id_number' => 'DEMO-1',
            'age' => 25, 'gender' => 'female', 'phone' => '05551234567',
            'email' => 'patient@example.test', 'address' => 'Test address',
        ]);
        $doctor = Doctor::create(['name' => 'Doctor', 'speciality' => 'General', 'phone' => '05551234567']);
        $this->appointment = Appointment::create([
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'status' => 'confirmed',
            'starts_at' => today()->addDay()->setTime(10, 30),
        ]);
        $this->outbox = Mail::mailer('array')->getSymfonyTransport();
    }

    public function test_scheduler_runs_at_nine_in_the_application_timezone(): void
    {
        $event = app(Schedule::class)->events();
        $reminder = collect($event)->sole(fn ($event) => str_contains($event->command, 'appointments:remind'));
        $this->assertTrue($reminder->isDue($this->app));
        $this->travel(1)->minute();
        $this->assertFalse($reminder->isDue($this->app));
    }

    public function test_command_only_dispatches_for_confirmed_appointments_with_email_tomorrow(): void
    {
        Queue::fake();
        foreach (['cancelled', 'pending', 'completed'] as $status) {
            $this->appointment->replicate()->fill(['status' => $status])->save();
        }
        foreach ([today()->endOfDay(), today()->addDays(2)] as $time) {
            $this->appointment->replicate()->fill(['starts_at' => $time])->save();
        }
        $this->artisan('appointments:remind --dry-run')->expectsOutput('Eligible appointments: 1')->assertSuccessful();
        Queue::assertNothingPushed();

        $this->artisan('appointments:remind')->assertSuccessful();
        Queue::assertPushed(SendAppointmentReminder::class, 1);
        Queue::assertPushedOn('reminders', SendAppointmentReminder::class, fn ($job) => $job->appointmentId === $this->appointment->id);

        $this->appointment->patient->update(['email' => null]);
        $this->artisan('appointments:remind --dry-run')->expectsOutput('Eligible appointments: 0')->assertSuccessful();
    }

    public function test_repeated_command_and_duplicate_job_send_only_once_using_current_address(): void
    {
        config(['queue.default' => 'database']);
        $this->artisan('appointments:remind')->assertSuccessful();
        $this->artisan('appointments:remind')->assertSuccessful();
        $this->assertDatabaseCount('jobs', 1);
        $this->assertNull($this->appointment->refresh()->reminder_sent_at);

        $this->appointment->patient->update(['email' => 'updated@example.test']);
        Queue::connection('database')->pop('reminders')->fire();
        $this->assertDatabaseCount('jobs', 0);
        $this->assertNotNull($this->appointment->refresh()->reminder_sent_at);

        (new SendAppointmentReminder($this->appointment->id))->handle();
        $this->artisan('appointments:remind')->expectsOutput('Eligible appointments: 0')->assertSuccessful();
        $message = $this->outbox->messages()->sole()->getOriginalMessage();
        $this->assertSame('updated@example.test', $message->getTo()[0]->getAddress());
        $this->assertStringContainsString('10:30', $message->getHtmlBody());
        $this->assertStringContainsString('تذكير بموعدك غداً', $message->getSubject());
    }

    public static function changes(): array
    {
        return [['cancelled'], ['pending'], ['completed'], ['deleted'], ['rescheduled'], ['missing_email'], ['invalid_email'], ['late']];
    }

    #[DataProvider('changes')]
    public function test_job_rechecks_eligibility_before_sending(string $change): void
    {
        $job = new SendAppointmentReminder($this->appointment->id);
        match ($change) {
            'deleted' => $this->appointment->delete(),
            'rescheduled' => $this->appointment->update(['starts_at' => today()->addDays(3)]),
            'missing_email' => $this->appointment->patient->update(['email' => null]),
            'invalid_email' => $this->appointment->patient->update(['email' => 'not-an-address']),
            'late' => $this->travel(1)->day(),
            default => $this->appointment->update(['status' => $change]),
        };

        $job->handle();
        $this->assertCount(0, $this->outbox->messages());
        $this->assertNull($this->appointment->fresh()?->reminder_sent_at);
    }

    public function test_rejected_message_can_be_retried(): void
    {
        $attempts = 0;
        Event::listen(MessageSending::class, function () use (&$attempts) {
            return ++$attempts > 1;
        });

        $job = new SendAppointmentReminder($this->appointment->id);
        try {
            $job->handle();
            $this->fail('The failed delivery should have raised an exception.');
        } catch (RuntimeException $e) {
            $this->assertStringContainsString('not accepted', $e->getMessage());
        }
        $this->assertNull($this->appointment->refresh()->reminder_sent_at);
        $job->handle();
        $this->assertNotNull($this->appointment->refresh()->reminder_sent_at);
        $this->assertCount(1, $this->outbox->messages());
    }

    public function test_local_preview_uses_the_log_mailer_and_hides_the_patient_address(): void
    {
        $this->app['env'] = 'local';
        config(['mail.mailers.log.transport' => 'array']);
        (new SendAppointmentReminder($this->appointment->id))->handle();

        $this->assertCount(0, $this->outbox->messages());
        $message = Mail::mailer('log')->getSymfonyTransport()->messages()->sole()->getOriginalMessage();
        $this->assertSame('preview@example.test', $message->getTo()[0]->getAddress());
        $this->assertStringNotContainsString('patient@example.test', $message->toString());
    }
}
