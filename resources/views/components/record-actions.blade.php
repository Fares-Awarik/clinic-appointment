@props(['resource', 'record'])
<div class="flex items-center gap-4">
    <a class="clinic-secondary" href="{{ route($resource.'.edit', $record) }}">تعديل</a>
    @can('delete '.$resource)
        <form action="{{ route($resource.'.destroy', $record) }}" method="POST" onsubmit="return confirm('هل تريد حذف هذا السجل؟')">
            @csrf
            @method('DELETE')
            <button class="text-sm font-semibold text-rose-700 hover:underline">حذف</button>
        </form>
    @endcan
</div>
