<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\User;
use Database\Seeders\RolesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AppointmentScheduleTest extends TestCase
{
    use RefreshDatabase;

    private Patient $patient;
    private Doctor $doctor;
    private Doctor $otherDoctor;

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo(today()->setTime(8, 0));
        $this->actingAs(User::factory()->create());
        $this->patient = Patient::create([
            'full_name' => 'Test Patient', 'national_id_number' => 'P001',
            'age' => 25, 'gender' => 'male', 'phone' => '05551234567', 'address' => 'Test address',
        ]);
        $this->doctor = Doctor::create(['name' => 'Doctor A', 'phone' => '05551234567', 'speciality' => 'General']);
        $this->otherDoctor = Doctor::create(['name' => 'Doctor B', 'phone' => '05551234568', 'speciality' => 'General']);
    }

    private function book(int $hour, string $status = 'pending', ?Doctor $doctor = null): Appointment
    {
        return Appointment::create([
            'doctor_id' => ($doctor ?? $this->doctor)->id,
            'patient_id' => $this->patient->id,
            'starts_at' => today()->addHours($hour),
            'status' => $status,
        ]);
    }

    public function test_combined_filters_exclude_each_non_match_and_survive_pagination(): void
    {
        $this->book(9, 'confirmed');
        $this->book(10, 'pending', $this->otherDoctor);
        $this->book(34);
        foreach (range(11, 21) as $hour) {
            $last = $this->book($hour);
        }

        $filters = ['date' => today()->toDateString(), 'doctor_id' => $this->doctor->id, 'status' => 'pending'];
        $page = $this->get(route('appointments.index', $filters))->assertOk()->viewData('appointments');
        $this->assertSame(11, $page->total());
        $this->assertCount(10, $page);
        $this->get($page->nextPageUrl())->assertOk()
            ->assertViewHas('appointments', fn ($rows) => $rows->pluck('id')->all() === [$last->id]);
    }

    public function test_invalid_filters_are_rejected(): void
    {
        $this->getJson(route('appointments.index', [
            'date' => '2026-02-30', 'doctor_id' => 999, 'status' => 'unknown',
        ]))->assertUnprocessable()->assertJsonValidationErrors(['date', 'doctor_id', 'status']);
    }

    public function test_dashboard_counts_match_the_linked_lists_and_today_is_chronological(): void
    {
        $late = $this->book(23, 'cancelled');
        $early = $this->book(0);
        $this->book(24);
        $this->book(12, 'confirmed');

        $this->get(route('dashboard'))->assertOk()
            ->assertViewHas('patientCount', 1)->assertViewHas('todayCount', 3)->assertViewHas('pendingCount', 2)
            ->assertSee(route('appointments.today'))->assertSee(route('appointments.index', ['status' => 'pending']))
            ->assertSee(route('patients.index'))->assertDontSee(route('appointments.create'));

        $this->get(route('appointments.today'))->assertOk()
            ->assertViewHas('appointments', fn ($rows) => $rows->total() === 3
                && $rows->first()->is($early) && $rows->last()->is($late))
            ->assertDontSee(route('appointments.update-status', $early));

        $this->get(route('appointments.index', ['status' => 'pending']))->assertOk()
            ->assertViewHas('appointments', fn ($rows) => $rows->total() === 2);
        $this->get(route('patients.index'))->assertOk()
            ->assertViewHas('patients', fn ($rows) => $rows->total() === 1);
    }

    public function test_booking_from_form_blocks_overlap_for_same_doctor_only(): void
    {
        $this->seed(RolesSeeder::class);
        auth()->user()->assignRole('receptionist');
        $this->get(route('appointments.create'))->assertOk();
        $input = [
            'doctor_id' => $this->doctor->id, 'patient_id' => $this->patient->id,
            'starts_at' => today()->setTime(10, 0)->format('Y-m-d\TH:i'),
        ];
        $this->post(route('appointments.store'), $input)->assertSessionHasNoErrors();
        $this->post(route('appointments.store'), $input)->assertSessionHasErrors('starts_at');
        $input['doctor_id'] = $this->otherDoctor->id;
        $this->post(route('appointments.store'), $input)->assertSessionHasNoErrors();
        $this->assertDatabaseCount('appointments', 2);
    }

    public function test_status_change_preserves_filters_and_blocks_conflicting_reactivation(): void
    {
        $this->seed(RolesSeeder::class);
        auth()->user()->assignRole('receptionist');
        $original = $this->book(10, 'cancelled');
        $replacement = $this->book(10);
        $url = route('appointments.index', ['doctor_id' => $this->doctor->id]);
        $this->get($url)->assertOk()->assertSee(route('appointments.update-status', $original));
        $this->from($url)->patch(route('appointments.update-status', $original), ['status' => 'confirmed'])
            ->assertRedirect($url)->assertSessionHas('error');
        $this->assertSame('cancelled', $original->refresh()->status);
        $this->from($url)->patch(route('appointments.update-status', $replacement), ['status' => 'confirmed'])
            ->assertRedirect($url)->assertSessionHas('success');
        $this->assertSame('confirmed', $replacement->refresh()->status);
    }

    public function test_user_without_permission_cannot_change_status(): void
    {
        $appointment = $this->book(11);
        $this->patch(route('appointments.update-status', $appointment), ['status' => 'cancelled'])
            ->assertForbidden();
        $this->assertSame('pending', $appointment->refresh()->status);
    }

    public function test_directories_and_forms_render_for_staff_without_delete_permission(): void
    {
        foreach (['doctors' => $this->doctor, 'patients' => $this->patient] as $resource => $record) {
            $this->get(route($resource.'.index'))->assertOk()
                ->assertSee(route($resource.'.edit', $record))->assertDontSee('حذف');
            $this->get(route($resource.'.create'))->assertOk()->assertSee(route($resource.'.store'));
            $this->get(route($resource.'.edit', $record))->assertOk()->assertSee($record->phone);
        }
    }

    public function test_doctor_phone_is_required_before_writing_to_database(): void
    {
        $data = ['name' => 'Test', 'speciality' => 'General', 'phone' => ''];
        $this->post(route('doctors.store'), $data)->assertSessionHasErrors('phone');
        $this->put(route('doctors.update', $this->doctor), $data)->assertSessionHasErrors('phone');
    }
}
