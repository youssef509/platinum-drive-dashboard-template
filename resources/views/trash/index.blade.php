@extends('layouts.app')

@section('title', 'سلة المهملات')

@php
    $breadcrumbs = [
        ['label' => 'الرئيسية', 'url' => route('dashboard')],
        ['label' => 'سلة المهملات', 'url' => route('trash.index')],
    ];
@endphp

@section('content')

<div class="flex items-center justify-between mb-5">
    <div>
        <h2 class="text-xl font-bold text-foreground">سلة المهملات</h2>
        <p class="text-sm text-muted-foreground mt-0.5">
            الملفات المحذوفة تُحذف نهائياً بعد 30 يوماً
        </p>
    </div>
    @if(isset($trashedFiles) && $trashedFiles->count() > 0)
    <button
        @click="$dispatch('open-modal', 'empty-trash')"
        class="btn-destructive btn-sm gap-1"
    >
        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
        إفراغ السلة
    </button>
    @endif
</div>

@if(isset($trashedFiles) && $trashedFiles->count() > 0)
<div class="space-y-2">
    @foreach($trashedFiles as $file)
    <div class="card flex items-center gap-4 p-3 sm:p-4">
        {{-- Icon --}}
        <div class="w-10 h-10 rounded-xl bg-secondary flex items-center justify-center shrink-0">
            <i data-lucide="file" class="w-5 h-5 text-muted-foreground"></i>
        </div>

        {{-- File info --}}
        <div class="flex-1 min-w-0">
            <p class="font-medium text-foreground truncate">{{ $file->name }}</p>
            <div class="flex items-center gap-3 mt-0.5">
                <span class="text-xs text-muted-foreground">{{ $file->size }}</span>
                <span class="text-xs text-muted-foreground">
                    حُذف {{ $file->deleted_at->diffForHumans() }}
                </span>
                @if($file->deleted_at->addDays(30)->isPast())
                <span class="badge-destructive text-[10px]">يُحذف قريباً</span>
                @else
                <span class="text-xs text-muted-foreground">
                    يُحذف نهائياً بعد {{ $file->deleted_at->addDays(30)->diffForHumans() }}
                </span>
                @endif
            </div>
        </div>

        {{-- Actions --}}
        <div class="flex items-center gap-2 shrink-0">
            {{-- Restore --}}
            <form method="POST" action="{{ route('trash.restore', $file->id) }}">
                @csrf @method('PATCH')
                <button type="submit" class="btn-outline btn-sm gap-1" title="استعادة">
                    <i data-lucide="undo-2" class="w-3.5 h-3.5"></i>
                    <span class="hidden sm:inline">استعادة</span>
                </button>
            </form>
            {{-- Permanent delete --}}
            <button
                @click="$dispatch('open-modal', 'perm-delete-{{ $file->id }}')"
                class="btn-ghost btn-icon h-8 w-8 rounded-md text-destructive"
                title="حذف نهائي"
            >
                <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
            </button>
        </div>
    </div>

    {{-- Per-file permanent delete confirm --}}
    @push('modals')
    <x-confirm-dialog
        :id="'perm-delete-' . $file->id"
        title="حذف نهائي"
        :description="'سيتم حذف \'' . $file->name . '\' نهائياً ولا يمكن استرداده. هل أنت متأكد؟'"
        action-label="حذف نهائياً"
        :form-action="route('trash.destroy', $file->id)"
        method="DELETE"
    />
    @endpush
    @endforeach
</div>
@if($trashedFiles->hasPages())
<div class="mt-6">{{ $trashedFiles->links() }}</div>
@endif
@else
<div class="flex flex-col items-center justify-center py-20 text-center">
    <div class="w-14 h-14 rounded-2xl bg-secondary flex items-center justify-center mb-4">
        <i data-lucide="trash-2" class="w-7 h-7 text-muted-foreground"></i>
    </div>
    <h3 class="text-base font-semibold text-foreground mb-1">سلة المهملات فارغة</h3>
    <p class="text-sm text-muted-foreground">لا توجد ملفات محذوفة</p>
</div>
@endif

{{-- Empty trash confirm --}}
@push('modals')
<x-confirm-dialog
    id="empty-trash"
    title="إفراغ سلة المهملات"
    description="سيتم حذف جميع الملفات في السلة نهائياً ولا يمكن استرداد أي منها. هل أنت متأكد؟"
    action-label="إفراغ السلة"
    :form-action="route('trash.empty')"
    method="DELETE"
/>
@endpush

@endsection
