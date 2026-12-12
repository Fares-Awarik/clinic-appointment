@props(['title'])
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} | العيادة</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-900 antialiased">
    <header class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-x-6 px-4 sm:px-8">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2 py-4 text-xl font-bold text-teal-900">
                <svg aria-hidden="true" viewBox="0 0 36 36" class="h-9 w-9">
                    <rect width="36" height="36" rx="11" fill="#0f766e"/>
                    <path d="M18 9v18M9 18h18" stroke="white" stroke-width="6" stroke-linecap="round"/>
                </svg>
                العيادة
            </a>
            <nav class="order-last flex w-full justify-between gap-2 text-sm font-semibold md:order-none md:w-auto md:gap-8">
                @foreach (['dashboard' => 'الرئيسية', 'appointments.index' => 'المواعيد', 'patients.index' => 'المرضى', 'doctors.index' => 'الأطباء'] as $name => $label)
                    @php($active = request()->routeIs(explode('.', $name)[0].'*'))
                    <a href="{{ route($name) }}" @if ($active) aria-current="page" @endif @class([
                        'border-b-2 py-3 hover:text-teal-700 md:py-6',
                        'border-teal-600 text-teal-700' => $active,
                        'border-transparent text-slate-600' => ! $active,
                    ])>{{ $label }}</a>
                @endforeach
            </nav>
            <div class="flex items-center gap-3 text-sm text-slate-600">
                <a href="{{ route('profile.edit') }}" class="max-w-28 truncate hover:underline">{{ auth()->user()->name }}</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="border-r pr-3 hover:text-teal-800">خروج</button>
                </form>
            </div>
        </div>
    </header>
    <main class="mx-auto max-w-6xl space-y-6 px-4 py-7 sm:px-8 sm:py-10">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h1 class="text-2xl font-bold sm:text-3xl">{{ $title }}</h1>
            <div class="flex flex-wrap items-center gap-3">{{ $actions ?? '' }}</div>
        </div>
        @if (session('success'))
            <p role="status" class="rounded-xl bg-teal-100 p-4 text-teal-900">{{ session('success') }}</p>
        @endif
        @if (session('error') || $errors->any())
            <div role="alert" class="rounded-xl bg-rose-50 p-4 text-rose-900">
                {{ session('error') }}
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif
        {{ $slot }}
    </main>
</body>
</html>
