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
    <title>@yield('title', 'Platinum Drive') — بلاتينيوم درايف</title>

    {{-- Vite: Tailwind CSS + app JS --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>
<body class="bg-background text-foreground antialiased" style="font-family:'Almarai',sans-serif">

{{-- Mobile sidebar overlay --}}
<div
    x-show="$store.sidebar.open"
    x-on:click="$store.sidebar.close()"
    x-transition:enter="transition-opacity duration-300"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition-opacity duration-300"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    class="fixed inset-0 z-40 lg:hidden"
    style="background:rgba(0,0,0,.5)"
    x-cloak
></div>

{{-- Sidebar --}}
<x-sidebar />

{{-- Main wrapper (sidebar is 256px on the right in RTL) --}}
<div class="lg:mr-64 min-h-screen flex flex-col">
    <x-header :breadcrumbs="isset($breadcrumbs) ? $breadcrumbs : []" />
    <main class="flex-1 p-3 sm:p-6">
        @yield('content')
    </main>
</div>

{{-- Toast notifications --}}
<x-toast-container />

@stack('modals')


@stack('scripts')
</body>
</html>
