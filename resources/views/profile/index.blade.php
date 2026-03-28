@extends('layouts.app')

@section('title', 'الملف الشخصي')

@php
    $breadcrumbs = [
        ['label' => 'الرئيسية', 'url' => route('dashboard')],
        ['label' => 'الملف الشخصي', 'url' => route('profile.index')],
    ];
@endphp

@section('content')
<div class="max-w-2xl" x-data="{ tab: 'general' }">

    <h2 class="text-xl font-bold text-foreground mb-5">الملف الشخصي</h2>

    {{-- Tabs --}}
    <div class="flex border-b border-border mb-6">
        <button @click="tab = 'general'"
                :class="tab === 'general' ? 'border-b-2 border-primary text-primary font-semibold' : 'text-muted-foreground hover:text-foreground'"
                class="px-4 py-2.5 text-sm transition-colors">
            <i data-lucide="user" class="w-4 h-4 inline ml-1.5"></i>
            عام
        </button>
        <button @click="tab = 'security'"
                :class="tab === 'security' ? 'border-b-2 border-primary text-primary font-semibold' : 'text-muted-foreground hover:text-foreground'"
                class="px-4 py-2.5 text-sm transition-colors">
            <i data-lucide="shield" class="w-4 h-4 inline ml-1.5"></i>
            الأمان
        </button>
        <button @click="tab = 'history'"
                :class="tab === 'history' ? 'border-b-2 border-primary text-primary font-semibold' : 'text-muted-foreground hover:text-foreground'"
                class="px-4 py-2.5 text-sm transition-colors">
            <i data-lucide="clock" class="w-4 h-4 inline ml-1.5"></i>
            السجل
        </button>
    </div>

    {{-- ── Tab: General ─────────────────────────────────────── --}}
    <div x-show="tab === 'general'">
        @if(session('profile_success'))
        <x-alert type="success" :message="session('profile_success')" class="mb-4" />
        @endif

        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-5">
            @csrf @method('PATCH')

            {{-- Avatar --}}
            <div class="flex items-center gap-4">
                <div class="relative" x-data="{ preview: null }">
                    <div class="w-16 h-16 rounded-full bg-primary/20 flex items-center justify-center overflow-hidden">
                        <template x-if="preview">
                            <img :src="preview" class="w-full h-full object-cover" />
                        </template>
                        <template x-if="!preview">
                            @if(auth()->user()->avatar)
                            <img src="{{ asset('storage/' . auth()->user()->avatar) }}"
                                 class="w-full h-full object-cover" />
                            @else
                            <span class="text-2xl font-bold text-primary">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </span>
                            @endif
                        </template>
                    </div>
                    <label for="avatar"
                           class="absolute -bottom-1 -left-1 w-6 h-6 rounded-full bg-primary text-primary-foreground
                                  flex items-center justify-center cursor-pointer hover:scale-110 transition-transform">
                        <i data-lucide="camera" class="w-3 h-3"></i>
                    </label>
                    <input
                        type="file"
                        id="avatar"
                        name="avatar"
                        accept="image/*"
                        class="hidden"
                        @change="preview = URL.createObjectURL($event.target.files[0])"
                    />
                </div>
                <div>
                    <p class="text-sm font-medium text-foreground">صورة الملف الشخصي</p>
                    <p class="text-xs text-muted-foreground">PNG, JPG حتى 2MB</p>
                </div>
            </div>

            {{-- Name --}}
            <div>
                <label for="name" class="form-label">الاسم الكامل</label>
                <input id="name" type="text" name="name" value="{{ auth()->user()->name }}"
                       class="form-input @error('name') border-destructive @enderror" required />
                @error('name')<p class="text-xs text-destructive mt-1">{{ $message }}</p>@enderror
            </div>

            {{-- Email (read-only) --}}
            <div>
                <label class="form-label">البريد الإلكتروني</label>
                <input type="email" value="{{ auth()->user()->email }}"
                       class="form-input bg-secondary cursor-not-allowed" readonly dir="ltr" />
                <p class="text-xs text-muted-foreground mt-1">لا يمكن تغيير البريد الإلكتروني</p>
            </div>

            <button type="submit" class="btn-default gap-2">
                <i data-lucide="save" class="w-4 h-4"></i>
                حفظ التغييرات
            </button>
        </form>
    </div>

    {{-- ── Tab: Security ────────────────────────────────────── --}}
    <div x-show="tab === 'security'" x-cloak>
        @if(session('password_success'))
        <x-alert type="success" :message="session('password_success')" class="mb-4" />
        @endif
        @if($errors->has('current_password') || $errors->has('new_password'))
        <x-alert type="error" :message="$errors->first()" class="mb-4" />
        @endif

        <form method="POST" action="{{ route('profile.password') }}" class="space-y-4">
            @csrf @method('PATCH')
            <div>
                <label for="current_password" class="form-label">كلمة المرور الحالية</label>
                <input id="current_password" type="password" name="current_password"
                       class="form-input" placeholder="••••••••" required />
            </div>
            <div>
                <label for="new_password" class="form-label">كلمة المرور الجديدة</label>
                <input id="new_password" type="password" name="new_password"
                       class="form-input" placeholder="••••••••" required minlength="8" />
            </div>
            <div>
                <label for="new_password_confirmation" class="form-label">تأكيد كلمة المرور</label>
                <input id="new_password_confirmation" type="password" name="new_password_confirmation"
                       class="form-input" placeholder="••••••••" required />
            </div>
            <button type="submit" class="btn-default gap-2">
                <i data-lucide="lock" class="w-4 h-4"></i>
                تغيير كلمة المرور
            </button>
        </form>
    </div>

    {{-- ── Tab: History ─────────────────────────────────────── --}}
    <div x-show="tab === 'history'" x-cloak>
        <div class="card p-0 overflow-hidden">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-border bg-secondary/50">
                        <th class="text-right text-xs font-medium text-muted-foreground px-4 py-3">التاريخ</th>
                        <th class="text-right text-xs font-medium text-muted-foreground px-4 py-3 hidden sm:table-cell">الجهاز</th>
                        <th class="text-right text-xs font-medium text-muted-foreground px-4 py-3 hidden md:table-cell">عنوان IP</th>
                        <th class="text-right text-xs font-medium text-muted-foreground px-4 py-3">الحالة</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @forelse($loginHistory ?? [] as $log)
                    <tr class="hover:bg-accent/50 transition-colors">
                        <td class="px-4 py-3 text-foreground text-xs">{{ $log->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-4 py-3 text-muted-foreground text-xs hidden sm:table-cell truncate max-w-[150px]">{{ $log->device ?? '—' }}</td>
                        <td class="px-4 py-3 text-muted-foreground text-xs hidden md:table-cell" dir="ltr">{{ $log->ip_address ?? '—' }}</td>
                        <td class="px-4 py-3">
                            @if($log->success)
                            <x-badge type="success" label="ناجح" />
                            @else
                            <x-badge type="destructive" label="فاشل" />
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-4 py-8 text-center text-sm text-muted-foreground">
                            لا يوجد سجل تسجيل دخول
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
