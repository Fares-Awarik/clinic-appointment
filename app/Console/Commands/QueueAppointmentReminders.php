<?php

namespace App\Console\Commands;

use App\Jobs\SendAppointmentReminder;
use App\Models\Appointment;
use Illuminate\Console\Command;

class QueueAppointmentReminders extends Command
{
    protected $signature = 'appointments:remind {--dry-run : Count eligible appointments only}';

    protected $description = 'Queue reminders for confirmed appointments tomorrow';

    public function handle(): int
    {
        $appointments = Appointment::dueForReminder()
            ->with('patient:id,email')
            ->lazyById(100, 'id');

        $eligible = 0;

        foreach ($appointments as $appointment) {
            if (! filter_var($appointment->patient?->email, FILTER_VALIDATE_EMAIL)) {
                continue;
            }

            $eligible++;
            if (! $this->option('dry-run')) {
                SendAppointmentReminder::dispatch($appointment->id);
            }
        }

        $this->info("Eligible appointments: {$eligible}");

        return self::SUCCESS;
    }
}
