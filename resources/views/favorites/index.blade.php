@extends('layouts.app')

@section('title', 'المفضلة')

@php
    $breadcrumbs = [
        ['label' => 'الرئيسية', 'url' => route('dashboard')],
        ['label' => 'المفضلة', 'url' => route('favorites.index')],
    ];
@endphp

@section('content')

<div x-data="fileView()">

    {{-- ── Toolbar ──────────────────────────────────────────────────── --}}
    <div class="flex items-center justify-between mb-5">
        <div>
            <h2 class="text-xl font-bold text-foreground">المفضلة</h2>
            <p class="text-sm text-muted-foreground mt-0.5">
                العناصر التي نجّمتها
                @if(isset($favorites)) ({{ $favorites->total() }}) @endif
            </p>
        </div>

        <div class="flex items-center border border-border rounded-lg overflow-hidden">
            <button @click="setView('list')"
                    :class="view === 'list' ? 'bg-primary text-primary-foreground' : 'bg-card text-muted-foreground hover:bg-accent'"
                    class="px-2.5 py-1.5 transition-colors">
                <i data-lucide="list" class="w-4 h-4"></i>
            </button>
            <button @click="setView('grid')"
                    :class="view === 'grid' ? 'bg-primary text-primary-foreground' : 'bg-card text-muted-foreground hover:bg-accent'"
                    class="px-2.5 py-1.5 transition-colors">
                <i data-lucide="layout-grid" class="w-4 h-4"></i>
            </button>
        </div>
    </div>

    {{-- ── Content ───────────────────────────────────────────────────── --}}
    @if(isset($favorites) && $favorites->count() > 0)
    <div
        :class="view === 'grid'
            ? 'grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-3'
            : 'flex flex-col gap-2'"
    >
        @foreach($favorites as $item)
            @if($item->type === 'folder')
                <x-folder-card :folder="$item" />
            @else
                <x-file-card :file="$item" />
            @endif
        @endforeach
    </div>
    @if($favorites->hasPages())
    <div class="mt-6">{{ $favorites->links() }}</div>
    @endif

    @else
    <div class="flex flex-col items-center justify-center py-20 text-center">
        <div class="w-14 h-14 rounded-2xl bg-yellow-50 dark:bg-yellow-900/10 flex items-center justify-center mb-4">
            <i data-lucide="star" class="w-7 h-7 text-yellow-500"></i>
        </div>
        <h3 class="text-base font-semibold text-foreground mb-1">لا توجد عناصر مفضلة</h3>
        <p class="text-sm text-muted-foreground mb-4">
            انقر على أيقونة النجمة ⭐ على أي ملف أو مجلد لإضافته إلى المفضلة
        </p>
        <a href="{{ route('files.index') }}" class="btn-outline btn-sm">
            <i data-lucide="folder" class="w-3.5 h-3.5"></i>
            تصفح الملفات
        </a>
    </div>
    @endif

</div>

@endsection
