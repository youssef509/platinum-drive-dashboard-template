@extends('layouts.app')

@section('title', 'الإشعارات')

@php
    $breadcrumbs = [
        ['label' => 'الرئيسية', 'url' => route('dashboard')],
        ['label' => 'الإشعارات', 'url' => route('notifications.index')],
    ];
@endphp

@section('content')

<div class="flex items-center justify-between mb-5">
    <div>
        <h2 class="text-xl font-bold text-foreground">الإشعارات</h2>
        @if(isset($unreadCount) && $unreadCount > 0)
        <p class="text-sm text-muted-foreground mt-0.5">{{ $unreadCount }} إشعار غير مقروء</p>
        @endif
    </div>
    <div class="flex items-center gap-2">
        @if(isset($unreadCount) && $unreadCount > 0)
        <form method="POST" action="{{ route('notifications.read-all') }}">
            @csrf @method('PATCH')
            <button type="submit" class="btn-outline btn-sm gap-1">
                <i data-lucide="check-check" class="w-3.5 h-3.5"></i>
                تحديد الكل مقروء
            </button>
        </form>
        @endif
        @if(isset($notifications) && $notifications->count() > 0)
        <button
            @click="$dispatch('open-modal', 'clear-all-notifs')"
            class="btn-ghost btn-sm text-muted-foreground gap-1"
        >
            <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
            مسح الكل
        </button>
        @endif
    </div>
</div>

{{-- Filter tabs --}}
<div class="flex border-b border-border mb-5" x-data="{ filter: 'all' }">
    @foreach(['all' => 'الكل', 'unread' => 'غير مقروء', 'upload' => 'رفع', 'share' => 'مشاركة', 'system' => 'النظام'] as $val => $label)
    <button
        @click="filter = '{{ $val }}'"
        :class="filter === '{{ $val }}' ? 'border-b-2 border-primary text-primary font-semibold' : 'text-muted-foreground hover:text-foreground'"
        class="px-3 py-2.5 text-xs sm:text-sm transition-colors"
    >
        {{ $label }}
    </button>
    @endforeach
</div>

{{-- Notifications list --}}
@if(isset($notifications) && $notifications->count() > 0)
<div class="space-y-2">
    @foreach($notifications as $notif)
    <div class="card flex items-start gap-4 p-3 sm:p-4 {{ !$notif->read_at ? 'border-primary/30 bg-primary/5' : '' }} group">
        {{-- Icon --}}
        <div class="w-9 h-9 rounded-xl bg-secondary flex items-center justify-center shrink-0 mt-0.5">
            <i data-lucide="{{ $notif->icon ?? 'bell' }}" class="w-4 h-4 text-muted-foreground"></i>
        </div>

        {{-- Content --}}
        <div class="flex-1 min-w-0">
            <p class="text-sm text-foreground leading-relaxed">{{ $notif->message }}</p>
            <p class="text-xs text-muted-foreground mt-1">{{ $notif->created_at->diffForHumans() }}</p>
        </div>

        {{-- Unread indicator + actions --}}
        <div class="flex items-center gap-2 shrink-0">
            @if(!$notif->read_at)
            <div class="w-2 h-2 rounded-full bg-primary"></div>
            @endif
            <form method="POST" action="{{ route('notifications.read', $notif->id) }}"
                  class="opacity-0 group-hover:opacity-100 transition-opacity">
                @csrf @method('PATCH')
                <button type="submit" class="btn-ghost btn-icon h-6 w-6 rounded-md" title="تحديد كمقروء">
                    <i data-lucide="check" class="w-3 h-3"></i>
                </button>
            </form>
        </div>
    </div>
    @endforeach
</div>
@if($notifications->hasPages())
<div class="mt-6">{{ $notifications->links() }}</div>
@endif
@else
<div class="flex flex-col items-center justify-center py-20 text-center">
    <div class="w-14 h-14 rounded-2xl bg-secondary flex items-center justify-center mb-4">
        <i data-lucide="bell-off" class="w-7 h-7 text-muted-foreground"></i>
    </div>
    <h3 class="text-base font-semibold text-foreground mb-1">لا توجد إشعارات</h3>
    <p class="text-sm text-muted-foreground">ستظهر الإشعارات هنا عند حدوث أي نشاط</p>
</div>
@endif

{{-- Clear all confirm --}}
@push('modals')
<x-confirm-dialog
    id="clear-all-notifs"
    title="مسح جميع الإشعارات"
    description="سيتم حذف جميع الإشعارات. هل أنت متأكد؟"
    action-label="مسح الكل"
    :form-action="route('notifications.clear')"
    method="DELETE"
/>
@endpush

@endsection
