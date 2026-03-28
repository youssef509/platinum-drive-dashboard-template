<!DOCTYPE html>
<html
    lang="ar"
    dir="rtl"
    x-data
    x-init="$store.theme.init()"
>
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>@yield('title', 'تسجيل الدخول') — Platinum Drive</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased min-h-screen flex items-center justify-center p-4"
      style="background:var(--pd-bg);color:var(--pd-fg);font-family:'Almarai',sans-serif">

<div class="w-full max-w-md">

    {{-- Logo --}}
    <div class="text-center mb-8">
        <a href="{{ url('/') }}" class="inline-flex items-center gap-3 group justify-center">
            <div class="w-12 h-12 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform"
                 style="background:var(--pd-primary)">
                <i data-lucide="hard-drive" class="w-6 h-6" style="color:var(--pd-primary-fg)"></i>
            </div>
            <div class="text-right">
                <div class="text-xl font-bold" style="color:var(--pd-fg)">Platinum Drive</div>
                <div class="text-xs" style="color:var(--pd-muted-fg)">منصة إدارة الملفات</div>
            </div>
        </a>
    </div>

    {{-- Card --}}
    <div class="card shadow-sm">
        @yield('content')
    </div>

    @yield('bottom-link')
</div>

<x-toast-container />

</body>
</html>
