@extends('layouts.guest')

@section('title', '404 — الصفحة غير موجودة')

@section('content')
<div class="min-h-screen flex items-center justify-center p-6 bg-background" dir="rtl">
    <div class="max-w-sm w-full text-center space-y-5">
        <div class="flex justify-center">
            <div class="w-20 h-20 rounded-3xl bg-secondary flex items-center justify-center">
                <i data-lucide="file-question" class="w-10 h-10 text-muted-foreground"></i>
            </div>
        </div>
        <div class="space-y-2">
            <h1 class="text-5xl font-bold text-foreground">404</h1>
            <h2 class="text-lg font-semibold text-foreground">الصفحة غير موجودة</h2>
            <p class="text-sm text-muted-foreground">
                الصفحة التي تبحث عنها غير موجودة أو ربما نُقلت إلى مكان آخر.
            </p>
        </div>
        <div class="flex gap-3 justify-center">
            <a href="{{ route('dashboard') }}" class="btn-default gap-2">
                <i data-lucide="home" class="w-4 h-4"></i>
                الرئيسية
            </a>
            <a href="{{ route('files.index') }}" class="btn-outline gap-2">
                <i data-lucide="folder" class="w-4 h-4"></i>
                ملفاتي
            </a>
        </div>
    </div>
</div>
@endsection
