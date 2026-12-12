<x-directory title="الأطباء" resource="doctors" add-label="إضافة طبيب" :records="$doctors">
    @foreach ($doctors as $doctor)
        <article class="grid items-center gap-4 break-words p-5 sm:grid-cols-[1fr_1fr_auto]">
            <div class="min-w-0">
                <h2 class="font-bold">{{ $doctor->name }}</h2>
                <p class="mt-1 text-sm text-slate-600">{{ $doctor->speciality }}</p>
            </div>
            <div class="flex flex-wrap items-center gap-4 text-sm">
                <bdi dir="ltr">{{ $doctor->phone }}</bdi>
                <span @class(['rounded-full px-3 py-1', 'bg-teal-50 text-teal-800' => $doctor->is_active, 'bg-slate-100 text-slate-600' => !$doctor->is_active])>
                    {{ $doctor->is_active ? 'نشط' : 'غير نشط' }}
                </span>
            </div>
            <x-record-actions resource="doctors" :record="$doctor" />
        </article>
    @endforeach
</x-directory>
