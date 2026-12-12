<x-clinic-layout title="إضافة موعد">
    <x-slot:actions>
        <a class="clinic-secondary" href="{{ route('appointments.index') }}">كل المواعيد</a>
    </x-slot:actions>
    <form method="POST" action="{{ route('appointments.store') }}" class="clinic-panel grid max-w-2xl gap-6 p-6">
        @csrf
        <label class="clinic-label">المريض
            <select name="patient_id" class="clinic-input" required>
                <option value="">اختر المريض</option>
                @foreach ($patients as $patient)
                    <option value="{{ $patient->id }}" @selected(old('patient_id') == $patient->id)>{{ $patient->full_name }}</option>
                @endforeach
            </select>
        </label>
        <label class="clinic-label">الطبيب
            <select name="doctor_id" class="clinic-input" required>
                <option value="">اختر الطبيب</option>
                @foreach ($doctors as $doctor)
                    <option value="{{ $doctor->id }}" @selected(old('doctor_id') == $doctor->id)>{{ $doctor->name }}</option>
                @endforeach
            </select>
        </label>
        <label class="clinic-label">تاريخ ووقت الموعد
            <input class="clinic-input" type="datetime-local" name="starts_at" value="{{ old('starts_at') }}" required>
        </label>
        <button class="clinic-primary justify-self-start">حفظ الموعد</button>
    </form>
</x-clinic-layout>
