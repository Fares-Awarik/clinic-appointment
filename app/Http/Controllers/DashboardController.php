<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Patient;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $today = today();
        $schedule = Appointment::whereDate('starts_at', $today);

        return view('dashboard', [
            'today' => $today,
            'patientCount' => Patient::count(),
            'todayCount' => $schedule->count(),
            'pendingCount' => Appointment::where('status', 'pending')->count(),
            'appointments' => $schedule->with(['doctor', 'patient'])
                ->orderBy('starts_at')->orderBy('id')->limit(5)->get(),
        ]);
    }
}
