<x-clinic-layout :title="$patient ? 'تعديل بيانات المريض' : 'إضافة مريض'">
    <form method="POST" action="{{ $patient ? route('patients.update', $patient) : route('patients.store') }}"
          class="clinic-panel grid max-w-3xl gap-5 p-6 sm:grid-cols-2">
        @csrf
        @if ($patient)
            @method('PUT')
        @endif
        <label class="clinic-label">الاسم الكامل
            <input class="clinic-input" type="text" name="full_name" value="{{ old('full_name', $patient?->full_name) }}" required maxlength="255">
        </label>
        <label class="clinic-label">الرقم الوطني
            <input class="clinic-input" type="text" name="national_id_number" value="{{ old('national_id_number', $patient?->national_id_number) }}" required maxlength="255">
        </label>
        <label class="clinic-label">العمر
            <input class="clinic-input" type="number" name="age" min="0" max="130" value="{{ old('age', $patient?->age) }}" required>
        </label>
        <label class="clinic-label">الجنس
            <select class="clinic-input" name="gender" required>
                <option value="">اختر الجنس</option>
                <option value="male" @selected(old('gender', $patient?->gender) === 'male')>ذكر</option>
                <option value="female" @selected(old('gender', $patient?->gender) === 'female')>أنثى</option>
            </select>
        </label>
        <label class="clinic-label">رقم الهاتف
            <input class="clinic-input" type="tel" name="phone" dir="ltr" value="{{ old('phone', $patient?->phone) }}" required>
        </label>
        <label class="clinic-label">البريد الإلكتروني (اختياري)
            <input class="clinic-input" type="email" name="email" dir="ltr" value="{{ old('email', $patient?->email) }}" maxlength="255">
        </label>
        <label class="clinic-label sm:col-span-2">العنوان
            <input class="clinic-input" type="text" name="address" value="{{ old('address', $patient?->address) }}" required maxlength="255">
        </label>
        <div class="flex gap-3 sm:col-span-2">
            <button class="clinic-primary">حفظ</button>
            <a class="clinic-secondary" href="{{ route('patients.index') }}">إلغاء</a>
        </div>
    </form>
</x-clinic-layout>
