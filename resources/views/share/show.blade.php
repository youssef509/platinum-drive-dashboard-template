@extends('layouts.guest')

@section('title', 'ملف مشترك — Platinum Drive')

@section('content')
<div class="min-h-screen flex items-center justify-center p-4 bg-background">
    <div class="w-full max-w-md space-y-4">

        {{-- Brand header --}}
        <div class="text-center mb-6">
            <div class="inline-flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-primary flex items-center justify-center">
                    <i data-lucide="hard-drive" class="w-5 h-5 text-primary-foreground"></i>
                </div>
                <span class="text-lg font-bold text-foreground">Platinum Drive</span>
            </div>
        </div>

        {{-- Password prompt (if protected) --}}
        @if(isset($requiresPassword) && $requiresPassword && !isset($file))
        <div class="card space-y-5">
            <div class="text-center">
                <div class="w-12 h-12 rounded-xl bg-secondary flex items-center justify-center mx-auto mb-3">
                    <i data-lucide="lock" class="w-6 h-6 text-muted-foreground"></i>
                </div>
                <h2 class="text-base font-bold text-foreground">ملف محمي بكلمة مرور</h2>
                <p class="text-sm text-muted-foreground mt-1">أدخل كلمة المرور للوصول إلى هذا الملف</p>
            </div>

            @if($errors->any())
            <x-alert type="error" :message="$errors->first()" />
            @endif

            <form method="POST" action="{{ route('share.unlock', $token) }}" class="space-y-4" dir="rtl">
                @csrf
                <div>
                    <label for="password" class="form-label">كلمة المرور</label>
                    <input id="password" type="password" name="password"
                           class="form-input" placeholder="••••••••" required autofocus />
                </div>
                <button type="submit" class="btn-default w-full gap-2">
                    <i data-lucide="unlock" class="w-4 h-4"></i>
                    الوصول إلى الملف
                </button>
            </form>
        </div>

        {{-- File view --}}
        @elseif(isset($file))
        <div class="card" dir="rtl">
            {{-- File info --}}
            <div class="flex items-center gap-4 mb-5">
                <div class="w-12 h-12 rounded-xl bg-secondary flex items-center justify-center shrink-0">
                    <i data-lucide="file" class="w-6 h-6 text-muted-foreground"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="font-semibold text-foreground truncate">{{ $file->name }}</p>
                    <p class="text-sm text-muted-foreground mt-0.5">{{ $file->size }}</p>
                </div>
            </div>

            {{-- Metadata --}}
            <div class="space-y-2 text-sm border-t border-border pt-4 mb-5">
                @if($share->expires_at)
                <div class="flex items-center justify-between">
                    <span class="text-muted-foreground">ينتهي الرابط</span>
                    <span class="text-foreground">{{ $share->expires_at->format('d/m/Y') }}</span>
                </div>
                @endif
                <div class="flex items-center justify-between">
                    <span class="text-muted-foreground">الصلاحية</span>
                    <x-badge :type="$share->permission === 'download' ? 'success' : 'info'"
                             :label="$share->permission === 'download' ? 'عرض وتنزيل' : 'عرض فقط'" />
                </div>
            </div>

            {{-- Actions --}}
            @if($share->permission === 'download')
            <a
                href="{{ route('share.download', $token) }}"
                class="btn-default w-full gap-2 justify-center"
            >
                <i data-lucide="download" class="w-4 h-4"></i>
                تنزيل الملف
            </a>
            @else
            <div class="alert-info">
                <i data-lucide="eye" class="w-4 h-4 shrink-0"></i>
                هذا الملف متاح للعرض فقط ولا يمكن تنزيله
            </div>
            @endif
        </div>

        {{-- Expired / invalid --}}
        @else
        <div class="card text-center space-y-4" dir="rtl">
            <div class="w-14 h-14 rounded-2xl bg-destructive/10 flex items-center justify-center mx-auto">
                <i data-lucide="link-2-off" class="w-7 h-7 text-destructive"></i>
            </div>
            <div>
                <h2 class="text-base font-bold text-foreground">الرابط غير صالح أو منتهي</h2>
                <p class="text-sm text-muted-foreground mt-1">
                    هذا الرابط لم يعد صالحاً. يُرجى التواصل مع من أرسله إليك.
                </p>
            </div>
        </div>
        @endif

    </div>
</div>
@endsection
