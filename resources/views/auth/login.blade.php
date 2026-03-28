@extends('layouts.auth')

@section('title', 'تسجيل الدخول')

@section('content')
<div x-data="{
    showTwoFactor: {{ old('show_2fa', false) ? 'true' : 'false' }},
    loading: false,
}" class="space-y-5 p-1">

    {{-- Title --}}
    <div class="text-right">
        <h1 class="text-xl font-bold text-foreground">تسجيل الدخول إلى حسابك</h1>
        <p class="text-sm text-muted-foreground mt-1">أدخل بياناتك للوصول إلى لوحة التحكم</p>
    </div>

    {{-- Error alert --}}
    @if($errors->any())
    <x-alert type="error" :message="$errors->first()" />
    @endif
    @if(session('status'))
    <x-alert type="info" :message="session('status')" />
    @endif

    {{-- Login form --}}
    <form
        method="POST"
        action="{{ route('login') }}"
        @submit="loading = true"
        class="space-y-4"
    >
        @csrf

        {{-- Email --}}
        <div>
            <label for="email" class="form-label">البريد الإلكتروني</label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="you@example.com"
                required
                autofocus
                autocomplete="email"
                dir="ltr"
                class="form-input @error('email') border-destructive @enderror"
            />
            @error('email')
            <p class="text-xs text-destructive mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Password --}}
        <div>
            <label for="password" class="form-label">كلمة المرور</label>
            <div class="relative" x-data="{ show: false }">
                <input
                    id="password"
                    :type="show ? 'text' : 'password'"
                    name="password"
                    placeholder="••••••••"
                    required
                    autocomplete="current-password"
                    class="form-input pl-10 @error('password') border-destructive @enderror"
                />
                <button
                    type="button"
                    @click="show = !show"
                    class="absolute left-3 top-1/2 -translate-y-1/2 text-muted-foreground hover:text-foreground"
                    tabindex="-1"
                >
                    <i data-lucide="eye"      x-show="!show" class="w-4 h-4"></i>
                    <i data-lucide="eye-off"  x-show="show"  class="w-4 h-4" x-cloak></i>
                </button>
            </div>
            @error('password')
            <p class="text-xs text-destructive mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- 2FA OTP (conditional) --}}
        <div x-show="showTwoFactor" x-cloak class="space-y-1">
            <div class="border-t border-border pt-4">
                <x-otp-input name="otp_code" label="رمز التحقق الثنائي (2FA)" :show-timer="true" />
            </div>
        </div>

        {{-- Submit button --}}
        <button
            type="submit"
            class="btn-default w-full h-10"
            :disabled="loading"
        >
            <span x-show="!loading">تسجيل الدخول</span>
            <span x-show="loading" x-cloak class="flex items-center gap-2">
                <i data-lucide="loader-2" class="w-4 h-4 animate-spin"></i>
                جاري التحقق...
            </span>
        </button>
    </form>
</div>
@endsection

@section('bottom-link')
<p class="text-center text-sm text-muted-foreground mt-4">
    ليس لديك حساب؟
    <a href="{{ route('register') }}" class="text-primary font-medium hover:underline">إنشاء حساب</a>
</p>
@endsection
