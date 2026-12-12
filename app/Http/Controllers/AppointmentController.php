<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAppointmentRequest;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'date' => 'nullable|date_format:Y-m-d',
            'doctor_id' => 'nullable|integer|exists:doctors,id',
            'status' => ['nullable', Rule::in(array_keys(Appointment::STATUSES))],
        ]);

        if ($request->routeIs('appointments.today')) {
            $filters['date'] = today()->toDateString();
        }

        $query = Appointment::with(['patient', 'doctor']);

        if (isset($filters['date'])) {
            $query->whereDate('starts_at', $filters['date']);
        }
        if (isset($filters['doctor_id'])) {
            $query->where('doctor_id', $filters['doctor_id']);
        }
        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        $appointments = $query->orderBy('starts_at')->orderBy('id')
            ->paginate(10)->withQueryString();
        $doctors = Doctor::orderBy('name')->get(['id', 'name']);

        return view('appointments.index', compact('appointments', 'filters', 'doctors'));
    }

    public function create()
    {
        $patients = Patient::orderBy('full_name')->get(['id', 'full_name']);
        $doctors = Doctor::orderBy('name')->get(['id', 'name']);

        return view('appointments.create', compact('patients', 'doctors'));
    }

    public function store(StoreAppointmentRequest $request)
    {
        $validated = $request->validated();
        $start = Carbon::parse($validated['starts_at']);

        if (Appointment::hasConflict($validated['doctor_id'], $start)) {
            return back()
                ->withErrors(['starts_at' => 'الطبيب لديه موعد متعارض في هذا الوقت.'])
                ->withInput();
        }

        Appointment::create($validated);

        return redirect()->route('appointments.create')->with('success', 'تم حفظ الموعد');
    }

    public function updateStatus(Request $request, Appointment $appointment)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(array_keys(Appointment::STATUSES))],
        ]);

        if ($validated['status'] !== 'cancelled'
            && Appointment::hasConflict($appointment->doctor_id, $appointment->starts_at, $appointment->id)) {
            return back()->with('error', 'لا يمكن تفعيل الموعد لأن وقت الطبيب محجوز.');
        }

        $appointment->update($validated);

        return back(fallback: route('appointments.index'))->with('success', 'تم تحديث حالة الموعد.');
    }
}
