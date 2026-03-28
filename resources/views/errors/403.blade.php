@extends('layouts.guest')

@section('title', '403 — غير مصرح')

@section('content')
<div class="min-h-screen flex items-center justify-center p-6 bg-background" dir="rtl">
    <div class="max-w-sm w-full text-center space-y-5">
        <div class="flex justify-center">
            <div class="w-20 h-20 rounded-3xl bg-red-100 dark:bg-red-900/20 flex items-center justify-center">
                <i data-lucide="shield-off" class="w-10 h-10 text-red-500"></i>
            </div>
        </div>
        <div class="space-y-2">
            <h1 class="text-5xl font-bold text-foreground">403</h1>
            <h2 class="text-lg font-semibold text-foreground">غير مصرح لك بالوصول</h2>
            <p class="text-sm text-muted-foreground">
                ليس لديك الصلاحية للوصول إلى هذه الصفحة.
                تأكد من أنك مسجّل الدخول بالحساب الصحيح.
            </p>
        </div>
        <a href="{{ route('dashboard') }}" class="btn-default gap-2 inline-flex">
            <i data-lucide="home" class="w-4 h-4"></i>
            العودة للرئيسية
        </a>
    </div>
</div>
@endsection
