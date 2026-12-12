<x-clinic-layout title="لوحة التحكم">
    <x-slot:actions>
        @can('create appointments')
            <a class="clinic-primary" href="{{ route('appointments.create') }}">+ إضافة موعد</a>
        @endcan
    </x-slot:actions>

    <div class="grid grid-cols-2 gap-4 sm:grid-cols-3">
        <a class="col-span-2 rounded-2xl bg-teal-800 p-6 text-white shadow-sm transition hover:bg-teal-900 sm:col-span-1"
           href="{{ route('appointments.today') }}">
            <div class="flex items-center justify-between">
                <span class="font-semibold">مواعيد اليوم</span>
                <svg viewBox="0 0 24 24" class="h-6 w-6 text-teal-200" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                    <rect x="3" y="5" width="18" height="16" rx="3"/><path d="M7 2v6m10-6v6M3 11h18"/>
                </svg>
            </div>
            <strong class="mt-4 block text-4xl">{{ $todayCount }}</strong>
            <span class="mt-2 block text-sm text-teal-100">{{ $today->locale('ar')->translatedFormat('l، j F Y') }}</span>
        </a>
        <a class="clinic-panel p-5 transition hover:border-teal-500 sm:p-6" href="{{ route('appointments.index', ['status' => 'pending']) }}">
            <div class="flex items-center justify-between gap-1">
                <span class="font-semibold">بانتظار التأكيد</span>
                <svg viewBox="0 0 24 24" class="h-6 w-6 shrink-0 text-amber-600" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                    <circle cx="12" cy="12" r="9"/><path d="M12 6v6l4 2"/>
                </svg>
            </div>
            <strong class="mt-4 block text-4xl">{{ $pendingCount }}</strong>
            <span class="mt-2 block text-sm text-slate-500">كل التواريخ</span>
        </a>
        <a class="clinic-panel p-5 transition hover:border-teal-500 sm:p-6" href="{{ route('patients.index') }}">
            <div class="flex items-center justify-between gap-1">
                <span class="font-semibold">المرضى</span>
                <svg viewBox="0 0 24 24" class="h-6 w-6 shrink-0 text-teal-700" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                    <circle cx="9" cy="8" r="4"/><path d="M2 21v-2a6 6 0 0 1 6-5h2a6 6 0 0 1 6 5v2m0-17a4 4 0 0 1 0 8m1 2a6 6 0 0 1 5 6"/>
                </svg>
            </div>
            <strong class="mt-4 block text-4xl">{{ $patientCount }}</strong>
            <span class="mt-2 block text-sm text-slate-500">إجمالي المسجّلين</span>
        </a>
    </div>

    <section class="clinic-panel">
        <div class="flex items-center justify-between gap-3 p-5">
            <h2 class="text-lg font-bold">جدول اليوم</h2>
            <a href="{{ route('appointments.today') }}" class="text-sm font-semibold text-teal-700 hover:underline">عرض الكل ←</a>
        </div>
        <x-schedule :appointments="$appointments" />
    </section>
</x-clinic-layout>
