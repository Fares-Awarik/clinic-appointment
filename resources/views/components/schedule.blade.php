@props(['appointments', 'editable' => false])
@php
    $statuses = \App\Models\Appointment::STATUSES;
    $canUpdate = $editable && auth()->user()->can('change appointment status');
@endphp
<div class="divide-y divide-slate-100">
    <div class="hidden gap-4 bg-slate-50 px-5 py-3 text-sm font-semibold text-slate-600 md:flex">
        <span class="w-32">التاريخ والوقت</span>
        <span class="flex-1">المريض</span>
        <span class="flex-1">الطبيب</span>
        <span class="w-32">الحالة</span>
        @if ($canUpdate)<span class="w-56">تغيير الحالة</span>@endif
    </div>
    @forelse ($appointments as $appointment)
        <article class="grid grid-cols-2 items-center gap-4 p-5 md:flex">
            <time class="md:w-32" datetime="{{ $appointment->starts_at->toIso8601String() }}">
                <strong class="inline-block text-lg tabular-nums" dir="ltr">{{ $appointment->starts_at->format('H:i') }}</strong>
                <span class="block text-sm text-slate-500">{{ $appointment->starts_at->format('Y-m-d') }}</span>
            </time>
            <div class="min-w-0 break-words font-semibold md:flex-1">
                <span class="block text-xs font-normal text-slate-500 md:hidden">المريض</span>
                {{ $appointment->patient->full_name }}
            </div>
            <div class="min-w-0 break-words text-slate-700 md:flex-1">
                <span class="block text-xs text-slate-500 md:hidden">الطبيب</span>
                {{ $appointment->doctor->name }}
            </div>
            <div class="md:w-32">
                <span @class([
                    'inline-flex items-center gap-2 rounded-full px-3 py-1 text-xs font-semibold',
                    'bg-amber-100 text-amber-900' => $appointment->status === 'pending',
                    'bg-teal-100 text-teal-900' => $appointment->status === 'confirmed',
                    'bg-rose-100 text-rose-900' => $appointment->status === 'cancelled',
                    'bg-sky-100 text-sky-900' => $appointment->status === 'completed',
                ])>
                    <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                    {{ $statuses[$appointment->status] ?? $appointment->status }}
                </span>
            </div>
            @if ($canUpdate)
                <form method="POST" action="{{ route('appointments.update-status', $appointment) }}"
                      class="col-span-2 flex gap-2 md:w-56">
                    @csrf
                    @method('PATCH')
                    <select name="status" class="clinic-input min-w-0 flex-1" aria-label="حالة موعد {{ $appointment->patient->full_name }}">
                        @foreach ($statuses as $value => $label)
                            <option value="{{ $value }}" @selected($appointment->status === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <button class="clinic-secondary">حفظ</button>
                </form>
            @endif
        </article>
    @empty
        <p class="p-10 text-center text-slate-500">لا توجد مواعيد للعرض</p>
    @endforelse
</div>
