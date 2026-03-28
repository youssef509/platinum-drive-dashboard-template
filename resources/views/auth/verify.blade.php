@extends('layouts.auth')

@section('title', 'تحقق من بريدك الإلكتروني')

@section('content')
<div class="space-y-5 p-1">

    <div class="text-right">
        <h1 class="text-xl font-bold text-foreground">تحقق من بريدك الإلكتروني</h1>
        <p class="text-sm text-muted-foreground mt-1">
            أرسلنا رمز مكوّن من 6 أرقام إلى
            <span class="font-medium text-foreground" dir="ltr">{{ request('email', '') }}</span>
        </p>
    </div>

    @if($errors->any())
    <x-alert type="error" :message="$errors->first()" />
    @endif
    @if(session('status'))
    <x-alert type="success" :message="session('status')" />
    @endif

    <form
        method="POST"
        action="{{ route('verify') }}"
        x-data="{ loading: false }"
        @submit="loading = true"
        class="space-y-5"
    >
        @csrf
        <input type="hidden" name="email" value="{{ request('email') }}" />

        {{-- OTP input --}}
        <x-otp-input name="otp_code" label="رمز التحقق" :show-timer="true" />

        {{-- Submit --}}
        <button
            type="submit"
            class="btn-default w-full h-10"
            :disabled="loading"
        >
            <span x-show="!loading">تأكيد البريد الإلكتروني</span>
            <span x-show="loading" x-cloak class="flex items-center gap-2">
                <i data-lucide="loader-2" class="w-4 h-4 animate-spin"></i>
                جاري التحقق...
            </span>
        </button>
    </form>

    {{-- Resend form --}}
    <div class="text-center">
        <p class="text-xs text-muted-foreground">لم تستلم البريد؟</p>
        <form method="POST" action="{{ route('verify.resend') }}" class="inline">
            @csrf
            <input type="hidden" name="email" value="{{ request('email') }}" />
            <button type="submit" class="text-xs text-primary hover:underline font-medium mt-1">
                إعادة إرسال رمز التحقق
            </button>
        </form>
    </div>
</div>
@endsection

@section('bottom-link')
<p class="text-center text-sm text-muted-foreground mt-4">
    <a href="{{ route('login') }}" class="text-primary font-medium hover:underline">العودة لتسجيل الدخول</a>
</p>
@endsection
