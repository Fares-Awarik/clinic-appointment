<x-directory title="المرضى" resource="patients" add-label="إضافة مريض" :records="$patients">
    @foreach ($patients as $patient)
        <article class="grid items-center gap-4 break-words p-5 sm:grid-cols-[1fr_1fr_auto]">
            <div class="min-w-0">
                <h2 class="font-bold">{{ $patient->full_name }}</h2>
                <p class="mt-1 text-sm text-slate-600">{{ $patient->gender === 'male' ? 'ذكر' : 'أنثى' }} · العمر {{ $patient->age }}</p>
                <p class="mt-1 text-sm text-slate-600">رقم الهوية {{ $patient->national_id_number }}</p>
            </div>
            <div class="min-w-0 space-y-1 text-sm text-slate-600">
                <bdi dir="ltr">{{ $patient->phone }}</bdi>
                <p>{{ $patient->email }}</p>
                <p>{{ $patient->address }}</p>
            </div>
            <x-record-actions resource="patients" :record="$patient" />
        </article>
    @endforeach
</x-directory>
