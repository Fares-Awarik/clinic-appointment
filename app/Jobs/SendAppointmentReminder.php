<?php

namespace App\Jobs;

use App\Mail\AppointmentReminder;
use App\Models\Appointment;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use RuntimeException;

class SendAppointmentReminder implements ShouldQueue, ShouldBeUnique
{
    use Queueable;

    public int $tries = 3;

    public int $backoff = 60;

    public int $uniqueFor = 86400;

    public function __construct(public int $appointmentId)
    {
        $this->onQueue('reminders');
    }

    public function uniqueId(): string
    {
        return (string) $this->appointmentId;
    }

    public function handle(): void
    {
        DB::transaction(function () {
            // A booking can change while the job waits. Also serialize duplicate deliveries.
            $appointment = Appointment::dueForReminder()
                ->lockForUpdate()
                ->find($this->appointmentId);

            if (! $appointment) {
                return;
            }

            $email = $appointment->patient?->email;
            if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
                return;
            }

            // A local preview must never send mail or log a patient's address.
            $local = app()->environment('local');
            $sent = Mail::mailer($local ? 'log' : null)
                ->to($local ? 'preview@example.test' : $email)
                ->send(new AppointmentReminder($appointment->starts_at));

            if (! $sent) {
                throw new RuntimeException('Appointment reminder was not accepted by the mailer.');
            }

            $appointment->reminder_sent_at = now();
            $appointment->saveOrFail();
        });
    }
}
