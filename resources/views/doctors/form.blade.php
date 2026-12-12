<x-clinic-layout :title="$doctor ? 'تعديل بيانات الطبيب' : 'إضافة طبيب'">
    <form method="POST" action="{{ $doctor ? route('doctors.update', $doctor) : route('doctors.store') }}"
          class="clinic-panel grid max-w-2xl gap-5 p-6">
        @csrf
        @if ($doctor)
            @method('PUT')
        @endif
        <label class="clinic-label">الاسم
            <input class="clinic-input" type="text" name="name" value="{{ old('name', $doctor?->name) }}" required maxlength="255">
        </label>
        <label class="clinic-label">الاختصاص
            <input class="clinic-input" type="text" name="speciality" value="{{ old('speciality', $doctor?->speciality) }}" required maxlength="255">
        </label>
        <label class="clinic-label">رقم الهاتف
            <input class="clinic-input" dir="ltr" type="tel" name="phone" value="{{ old('phone', $doctor?->phone) }}" required maxlength="20">
        </label>
        <div class="flex gap-3">
            <button class="clinic-primary">حفظ</button>
            <a class="clinic-secondary" href="{{ route('doctors.index') }}">إلغاء</a>
        </div>
    </form>
</x-clinic-layout>
