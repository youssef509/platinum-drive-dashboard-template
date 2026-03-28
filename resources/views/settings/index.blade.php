@extends('layouts.app')

@section('title', 'الإعدادات')

@php
    $breadcrumbs = [
        ['label' => 'الرئيسية', 'url' => route('dashboard')],
        ['label' => 'الإعدادات', 'url' => route('settings.index')],
    ];
    $user = auth()->user();
    $prefs = $user->preferences ?? (object)[];
@endphp

@section('content')
<div class="max-w-2xl">

    <h2 class="text-xl font-bold text-foreground mb-5">الإعدادات</h2>

    @if(session('settings_success'))
    <x-alert type="success" :message="session('settings_success')" :dismissible="true" class="mb-5" />
    @endif

    <form method="POST" action="{{ route('settings.update') }}" class="space-y-6">
        @csrf @method('PATCH')

        {{-- ── Section: General ──────────────────────────────── --}}
        <div class="card space-y-4">
            <h3 class="font-semibold text-foreground flex items-center gap-2 border-b border-border pb-3">
                <i data-lucide="sliders" class="w-4 h-4 text-muted-foreground"></i>
                عام
            </h3>

            {{-- Theme --}}
            <div>
                <label class="form-label">المظهر</label>
                <div class="flex gap-2 mt-1">
                    @foreach(['light' => ['label' => 'نهاري', 'icon' => 'sun'], 'dark' => ['label' => 'ليلي', 'icon' => 'moon'], 'system' => ['label' => 'النظام', 'icon' => 'monitor']] as $val => $opt)
                    <label class="flex-1 flex flex-col items-center gap-1.5 p-3 rounded-lg border border-border cursor-pointer
                                  hover:border-primary/50 transition-colors has-[:checked]:border-primary has-[:checked]:bg-primary/5">
                        <input type="radio" name="theme" value="{{ $val }}"
                               class="sr-only"
                               {{ ($prefs->theme ?? 'system') === $val ? 'checked' : '' }} />
                        <i data-lucide="{{ $opt['icon'] }}" class="w-5 h-5 text-muted-foreground"></i>
                        <span class="text-xs font-medium text-foreground">{{ $opt['label'] }}</span>
                    </label>
                    @endforeach
                </div>
            </div>

            {{-- Language --}}
            <div>
                <label for="language" class="form-label">اللغة</label>
                <select id="language" name="language" class="form-input">
                    <option value="ar" {{ ($prefs->language ?? 'ar') === 'ar' ? 'selected' : '' }}>العربية</option>
                    <option value="en" {{ ($prefs->language ?? 'ar') === 'en' ? 'selected' : '' }}>English</option>
                </select>
            </div>

            {{-- Date format --}}
            <div>
                <label for="date_format" class="form-label">تنسيق التاريخ</label>
                <select id="date_format" name="date_format" class="form-input">
                    <option value="DD/MM/YYYY" {{ ($prefs->date_format ?? 'DD/MM/YYYY') === 'DD/MM/YYYY' ? 'selected' : '' }}>DD/MM/YYYY</option>
                    <option value="MM/DD/YYYY" {{ ($prefs->date_format ?? '') === 'MM/DD/YYYY' ? 'selected' : '' }}>MM/DD/YYYY</option>
                    <option value="YYYY-MM-DD" {{ ($prefs->date_format ?? '') === 'YYYY-MM-DD' ? 'selected' : '' }}>YYYY-MM-DD</option>
                </select>
            </div>

            {{-- Time format --}}
            <div>
                <label class="form-label">تنسيق الوقت</label>
                <div class="flex gap-3 mt-1">
                    @foreach(['12h' => '12 ساعة', '24h' => '24 ساعة'] as $val => $label)
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="time_format" value="{{ $val }}"
                               class="w-4 h-4 accent-primary"
                               {{ ($prefs->time_format ?? '12h') === $val ? 'checked' : '' }} />
                        <span class="text-sm text-foreground">{{ $label }}</span>
                    </label>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- ── Section: Notifications ─────────────────────────── --}}
        <div class="card space-y-4">
            <h3 class="font-semibold text-foreground flex items-center gap-2 border-b border-border pb-3">
                <i data-lucide="bell" class="w-4 h-4 text-muted-foreground"></i>
                الإشعارات
            </h3>
            @foreach([
                ['key' => 'notify_upload',  'label' => 'إشعار عند رفع ملف'],
                ['key' => 'notify_share',   'label' => 'إشعار عند مشاركة ملف معك'],
                ['key' => 'notify_email',   'label' => 'إشعارات البريد الإلكتروني'],
            ] as $toggle)
            <div class="flex items-center justify-between">
                <span class="text-sm text-foreground">{{ $toggle['label'] }}</span>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" name="{{ $toggle['key'] }}" value="1"
                           class="sr-only peer"
                           {{ ($prefs->{$toggle['key']} ?? true) ? 'checked' : '' }} />
                    <div class="w-10 h-5 bg-secondary peer-focus:ring-2 peer-focus:ring-ring rounded-full peer
                                peer-checked:bg-primary transition-colors">
                        <div class="absolute top-0.5 right-0.5 peer-checked:right-auto peer-checked:left-0.5
                                    w-4 h-4 bg-white rounded-full shadow transition-all"></div>
                    </div>
                </label>
            </div>
            @endforeach
        </div>

        {{-- ── Section: File Management ──────────────────────── --}}
        <div class="card space-y-4">
            <h3 class="font-semibold text-foreground flex items-center gap-2 border-b border-border pb-3">
                <i data-lucide="folder" class="w-4 h-4 text-muted-foreground"></i>
                إدارة الملفات
            </h3>
            <div>
                <label class="form-label">عرض الملفات الافتراضي</label>
                <div class="flex gap-3 mt-1">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="default_view" value="grid"
                               class="w-4 h-4 accent-primary"
                               {{ ($prefs->default_view ?? 'grid') === 'grid' ? 'checked' : '' }} />
                        <span class="text-sm text-foreground">شبكي</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="default_view" value="list"
                               class="w-4 h-4 accent-primary"
                               {{ ($prefs->default_view ?? 'grid') === 'list' ? 'checked' : '' }} />
                        <span class="text-sm text-foreground">قائمة</span>
                    </label>
                </div>
            </div>
            <div>
                <label for="trash_auto_delete" class="form-label">الحذف التلقائي من السلة (بالأيام)</label>
                <input type="number" id="trash_auto_delete" name="trash_auto_delete" min="1" max="365"
                       value="{{ $prefs->trash_auto_delete ?? 30 }}"
                       class="form-input w-32" />
            </div>
        </div>

        {{-- Save button --}}
        <div class="flex gap-3">
            <button type="submit" class="btn-default gap-2">
                <i data-lucide="save" class="w-4 h-4"></i>
                حفظ الإعدادات
            </button>
            <a href="{{ route('dashboard') }}" class="btn-outline">إلغاء</a>
        </div>
    </form>
</div>
@endsection
