@extends('layouts.guest')

@section('title', 'صيانة مجدولة — Platinum Drive')

@section('content')
<div class="min-h-screen flex items-center justify-center p-6 bg-background" dir="rtl">
    <div class="max-w-md w-full text-center space-y-6">

        {{-- Animated icon --}}
        <div class="flex justify-center">
            <div class="w-20 h-20 rounded-3xl bg-orange-100 dark:bg-orange-900/20 flex items-center justify-center
                        animate-pulse">
                <i data-lucide="wrench" class="w-10 h-10 text-orange-500"></i>
            </div>
        </div>

        <div class="space-y-2">
            <h1 class="text-2xl font-bold text-foreground">نحن في وضع الصيانة</h1>
            <p class="text-muted-foreground leading-relaxed">
                نُجري تحديثات وتحسينات على المنصة. سنعود قريباً إن شاء الله.
                نعتذر عن هذا الانقطاع المؤقت.
            </p>
        </div>

        <div class="alert-warning inline-flex mx-auto">
            <i data-lucide="clock" class="w-4 h-4 shrink-0"></i>
            <span>يُتوقع العودة في أقرب وقت ممكن</span>
        </div>

        <p class="text-xs text-muted-foreground">
            إذا كنت مسؤولاً،
            <a href="{{ route('login') }}" class="text-primary hover:underline">سجّل دخولك هنا</a>
        </p>
    </div>
</div>
@endsection
