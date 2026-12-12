<x-clinic-layout :title="request()->routeIs('appointments.today') ? 'مواعيد اليوم' : 'المواعيد'">
    <x-slot:actions>
        <a class="clinic-secondary" href="{{ route('appointments.today') }}">مواعيد اليوم</a>
        @can('create appointments')
            <a class="clinic-primary" href="{{ route('appointments.create') }}">+ إضافة موعد</a>
        @endcan
    </x-slot:actions>

    <form method="GET" action="{{ route('appointments.index') }}" class="clinic-panel grid items-end gap-4 p-5 sm:grid-cols-2 lg:grid-cols-[1fr_1fr_1fr_auto]">
        <label class="clinic-label">التاريخ
            <input type="date" name="date" class="clinic-input" value="{{ $filters['date'] ?? '' }}">
        </label>
        <label class="clinic-label">الطبيب
            <select name="doctor_id" class="clinic-input">
                <option value="">كل الأطباء</option>
                @foreach ($doctors as $doctor)
                    <option value="{{ $doctor->id }}" @selected(($filters['doctor_id'] ?? null) == $doctor->id)>{{ $doctor->name }}</option>
                @endforeach
            </select>
        </label>
        <label class="clinic-label">الحالة
            <select name="status" class="clinic-input">
                <option value="">كل الحالات</option>
                @foreach (\App\Models\Appointment::STATUSES as $value => $label)
                    <option value="{{ $value }}" @selected(($filters['status'] ?? null) === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </label>
        <div class="flex items-center gap-4">
            <button class="clinic-primary flex-1">عرض النتائج</button>
            <a class="text-sm text-teal-800 hover:underline" href="{{ route('appointments.index') }}">كل المواعيد</a>
        </div>
    </form>

    <section class="clinic-panel">
        <h2 class="p-5 font-bold">جدول المواعيد <span class="mr-1 text-teal-700">({{ $appointments->total() }})</span></h2>
        <x-schedule :appointments="$appointments" editable />
    </section>
    {{ $appointments->links() }}
</x-clinic-layout>
