@props(['title', 'resource', 'addLabel', 'records'])
<x-clinic-layout :title="$title">
    <x-slot:actions>
        <a class="clinic-primary" href="{{ route($resource.'.create') }}">+ {{ $addLabel }}</a>
    </x-slot:actions>
    <form method="GET" action="{{ route($resource.'.index') }}" class="flex items-center gap-3">
        <input class="clinic-input max-w-md" type="search" name="search" maxlength="100"
               value="{{ request('search') }}" placeholder="بحث بالاسم" aria-label="بحث بالاسم">
        <button class="clinic-primary">بحث</button>
        <a class="shrink-0 text-sm text-teal-800 hover:underline" href="{{ route($resource.'.index') }}">عرض الكل</a>
    </form>
    <section class="clinic-panel divide-y divide-slate-100">
        {{ $slot }}
        @if ($records->isEmpty())
            <p class="p-10 text-center text-slate-500">لا توجد نتائج</p>
        @endif
    </section>
    {{ $records->links() }}
</x-clinic-layout>
