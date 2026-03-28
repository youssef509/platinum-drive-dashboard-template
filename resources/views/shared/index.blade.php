@extends('layouts.app')

@section('title', 'المشاركة')

@php
    $breadcrumbs = [
        ['label' => 'الرئيسية', 'url' => route('dashboard')],
        ['label' => 'المشاركة', 'url' => route('shared.index')],
    ];
@endphp

@section('content')

<div class="mb-5">
    <h2 class="text-xl font-bold text-foreground">ملفات المشاركة</h2>
</div>

<div x-data="{ tab: 'with_me' }">

    {{-- ── Tab bar ──────────────────────────────────────────────────── --}}
    <div class="flex gap-1 p-1 rounded-xl mb-6"
         style="background:var(--pd-secondary)">
        <button
            @click="tab = 'with_me'"
            :class="tab === 'with_me'
                ? 'bg-card text-foreground shadow-sm'
                : 'text-muted-foreground hover:text-foreground hover:bg-card/50'"
            class="flex-1 flex items-center justify-center gap-2 px-4 py-2 rounded-lg text-sm font-medium transition-all duration-150"
        >
            <i data-lucide="users" class="w-4 h-4"></i>
            شاركوها معي
            @if(isset($sharedWithMe) && $sharedWithMe->count() > 0)
            <span class="badge badge-default text-xs">{{ $sharedWithMe->count() }}</span>
            @endif
        </button>
        <button
            @click="tab = 'by_me'"
            :class="tab === 'by_me'
                ? 'bg-card text-foreground shadow-sm'
                : 'text-muted-foreground hover:text-foreground hover:bg-card/50'"
            class="flex-1 flex items-center justify-center gap-2 px-4 py-2 rounded-lg text-sm font-medium transition-all duration-150"
        >
            <i data-lucide="share-2" class="w-4 h-4"></i>
            شاركتها أنا
            @if(isset($sharedByMe) && $sharedByMe->count() > 0)
            <span class="badge badge-default text-xs">{{ $sharedByMe->count() }}</span>
            @endif
        </button>
    </div>

    {{-- ── Shared with me ───────────────────────────────────────────── --}}
    <div x-show="tab === 'with_me'">
        @if(isset($sharedWithMe) && $sharedWithMe->count() > 0)
        <div class="space-y-2">
            @foreach($sharedWithMe as $share)
            <div class="card flex items-center gap-4 p-3 sm:p-4">
                <div class="w-10 h-10 rounded-xl bg-blue-50 dark:bg-blue-900/10 flex items-center justify-center shrink-0">
                    <i data-lucide="file" class="w-5 h-5 text-blue-500"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="font-medium text-foreground truncate">{{ $share->file->name }}</p>
                    <div class="flex items-center gap-2 mt-1">
                        <span class="text-xs text-muted-foreground">بواسطة {{ $share->owner->name }}</span>
                        @if($share->expires_at)
                        <span class="badge badge-warning text-[10px]">ينتهي {{ $share->expires_at->diffForHumans() }}</span>
                        @endif
                        @if($share->password)
                        <span class="badge badge-default text-[10px]">
                            <i data-lucide="lock" class="w-2.5 h-2.5"></i> محمي
                        </span>
                        @endif
                        <span class="badge badge-info text-[10px]">
                            {{ $share->permission === 'download' ? 'تنزيل' : 'عرض فقط' }}
                        </span>
                    </div>
                </div>
                <a href="{{ route('files.download', $share->file_id) }}"
                   class="btn-outline btn-sm gap-1 shrink-0">
                    <i data-lucide="download" class="w-3.5 h-3.5"></i>
                    تنزيل
                </a>
            </div>
            @endforeach
        </div>
        @else
        <div class="flex flex-col items-center justify-center py-20 text-center">
            <div class="w-14 h-14 rounded-2xl bg-secondary flex items-center justify-center mb-4">
                <i data-lucide="users" class="w-7 h-7 text-muted-foreground"></i>
            </div>
            <h3 class="text-base font-semibold text-foreground mb-1">لا توجد مشاركات</h3>
            <p class="text-sm text-muted-foreground">لم يشارك أحد ملفات معك بعد</p>
        </div>
        @endif
    </div>

    {{-- ── Shared by me ─────────────────────────────────────────────── --}}
    <div x-show="tab === 'by_me'" x-cloak>
        @if(isset($sharedByMe) && $sharedByMe->count() > 0)
        <div class="space-y-2">
            @foreach($sharedByMe as $share)
            <div class="card flex items-center gap-4 p-3 sm:p-4">
                <div class="w-10 h-10 rounded-xl bg-green-50 dark:bg-green-900/10 flex items-center justify-center shrink-0">
                    <i data-lucide="file" class="w-5 h-5 text-green-500"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="font-medium text-foreground truncate">{{ $share->file->name }}</p>
                    <div class="flex items-center gap-2 mt-1">
                        @if($share->expires_at)
                        <span class="badge badge-warning text-[10px]">ينتهي {{ $share->expires_at->diffForHumans() }}</span>
                        @else
                        <span class="badge badge-default text-[10px]">لا ينتهي</span>
                        @endif
                        @if($share->password)
                        <span class="badge badge-default text-[10px]">
                            <i data-lucide="lock" class="w-2.5 h-2.5"></i> محمي
                        </span>
                        @endif
                    </div>
                    <div class="flex items-center gap-2 mt-1.5" x-data="{ copied: false }">
                        <input
                            type="text"
                            readonly
                            value="{{ route('share.show', $share->token) }}"
                            class="form-input h-7 text-xs flex-1 bg-secondary"
                            dir="ltr"
                        />
                        <button
                            @click="navigator.clipboard.writeText('{{ route('share.show', $share->token) }}').then(() => { copied = true; setTimeout(() => copied = false, 2000) })"
                            class="btn-ghost btn-icon shrink-0"
                        >
                            <i data-lucide="check" class="w-3.5 h-3.5 text-green-500" x-show="copied" x-cloak></i>
                            <i data-lucide="copy"  class="w-3.5 h-3.5" x-show="!copied"></i>
                        </button>
                    </div>
                </div>
                <form method="POST" action="{{ route('shares.destroy', $share->id) }}" class="shrink-0">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn-ghost btn-icon"
                            style="color:var(--pd-destructive)">
                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                    </button>
                </form>
            </div>
            @endforeach
        </div>
        @else
        <div class="flex flex-col items-center justify-center py-20 text-center">
            <div class="w-14 h-14 rounded-2xl bg-secondary flex items-center justify-center mb-4">
                <i data-lucide="link" class="w-7 h-7 text-muted-foreground"></i>
            </div>
            <h3 class="text-base font-semibold text-foreground mb-1">لم تشارك أي ملفات</h3>
            <p class="text-sm text-muted-foreground">ابدأ بمشاركة ملفاتك مع الآخرين</p>
        </div>
        @endif
    </div>

</div>

@endsection
