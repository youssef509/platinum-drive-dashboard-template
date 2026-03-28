@extends('layouts.auth')

@section('title', 'إنشاء حساب')

@section('content')
<div class="space-y-5 p-1">

    <div class="text-right">
        <h1 class="text-xl font-bold text-foreground">إنشاء حساب جديد</h1>
        <p class="text-sm text-muted-foreground mt-1">أنشئ حسابك للوصول إلى Platinum Drive</p>
    </div>

    {{-- If registration disabled by admin --}}
    @if(isset($registrationDisabled) && $registrationDisabled)
    <x-alert type="info" message="التسجيل مغلق حالياً. يُرجى التواصل مع المسؤول." />
    @else

    @if($errors->any())
    <x-alert type="error" :message="$errors->first()" />
    @endif

    <form
        method="POST"
        action="{{ route('register') }}"
        x-data="{ loading: false }"
        @submit="loading = true"
        class="space-y-4"
    >
        @csrf

        {{-- Name --}}
        <div>
            <label for="name" class="form-label">الاسم الكامل</label>
            <input
                id="name"
                type="text"
                name="name"
                value="{{ old('name') }}"
                placeholder="محمد أحمد"
                required
                autofocus
                class="form-input @error('name') border-destructive @enderror"
            />
            @error('name')
            <p class="text-xs text-destructive mt-1">{{ $message }}</p>
            @enderror
        </div>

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
                dir="ltr"
                class="form-input @error('email') border-destructive @enderror"
            />
            @error('email')
            <p class="text-xs text-destructive mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Password --}}
        <div x-data="{ show: false }">
            <label for="password" class="form-label">كلمة المرور</label>
            <div class="relative">
                <input
                    id="password"
                    :type="show ? 'text' : 'password'"
                    name="password"
                    placeholder="••••••••"
                    required
                    minlength="8"
                    class="form-input pl-10 @error('password') border-destructive @enderror"
                />
                <button type="button" @click="show = !show"
                        class="absolute left-3 top-1/2 -translate-y-1/2 text-muted-foreground" tabindex="-1">
                    <i data-lucide="eye"     x-show="!show" class="w-4 h-4"></i>
                    <i data-lucide="eye-off" x-show="show"  class="w-4 h-4" x-cloak></i>
                </button>
            </div>
            <p class="text-xs text-muted-foreground mt-1">8 أحرف على الأقل</p>
            @error('password')
            <p class="text-xs text-destructive mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Confirm Password --}}
        <div x-data="{ show: false }">
            <label for="password_confirmation" class="form-label">تأكيد كلمة المرور</label>
            <div class="relative">
                <input
                    id="password_confirmation"
                    :type="show ? 'text' : 'password'"
                    name="password_confirmation"
                    placeholder="••••••••"
                    required
                    class="form-input pl-10"
                />
                <button type="button" @click="show = !show"
                        class="absolute left-3 top-1/2 -translate-y-1/2 text-muted-foreground" tabindex="-1">
                    <i data-lucide="eye"     x-show="!show" class="w-4 h-4"></i>
                    <i data-lucide="eye-off" x-show="show"  class="w-4 h-4" x-cloak></i>
                </button>
            </div>
        </div>

        <button
            type="submit"
            class="btn-default w-full h-10"
            :disabled="loading"
        >
            <span x-show="!loading">إنشاء الحساب</span>
            <span x-show="loading" x-cloak class="flex items-center gap-2">
                <i data-lucide="loader-2" class="w-4 h-4 animate-spin"></i>
                جاري الإنشاء...
            </span>
        </button>
    </form>

    @endif
</div>
@endsection

@section('bottom-link')
<p class="text-center text-sm text-muted-foreground mt-4">
    لديك حساب بالفعل؟
    <a href="{{ route('login') }}" class="text-primary font-medium hover:underline">تسجيل الدخول</a>
</p>
@endsection
