@extends('layouts.app')

@section('title', 'البحث')

@php
    $breadcrumbs = [
        ['label' => 'الرئيسية', 'url' => route('dashboard')],
        ['label' => 'البحث', 'url' => route('search.index')],
    ];
@endphp

@section('content')

<div x-data="{ ...searchBar(), ...fileView() }">

    {{-- ── Title ───────────────────────────────────────────────────── --}}
    <h2 class="text-xl font-bold text-foreground mb-4">البحث</h2>

    {{-- ── Search bar + filters in one row ────────────────────────── --}}
    <div class="flex flex-wrap items-center gap-2 mb-5">

        {{-- Search input (grows) --}}
        <div class="relative flex-1 min-w-48">
            <i data-lucide="search"
               class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-muted-foreground pointer-events-none"></i>
            <input
                type="text"
                x-model="query"
                x-on:input="onInput()"
                placeholder="ابحث عن ملف أو مجلد..."
                class="form-input pr-9 h-9"
                autofocus
            />
            <button x-show="query.length > 0" @click="clear()" x-cloak
                    class="absolute left-3 top-1/2 -translate-y-1/2 text-muted-foreground hover:text-foreground">
                <i data-lucide="x" class="w-3.5 h-3.5"></i>
            </button>
        </div>

        {{-- Type filter --}}
        <select class="form-input h-9 text-xs py-0 w-auto" name="type">
            <option value="">جميع الأنواع</option>
            <option value="image"    {{ request('type') === 'image'    ? 'selected' : '' }}>صور</option>
            <option value="video"    {{ request('type') === 'video'    ? 'selected' : '' }}>فيديو</option>
            <option value="document" {{ request('type') === 'document' ? 'selected' : '' }}>مستندات</option>
            <option value="archive"  {{ request('type') === 'archive'  ? 'selected' : '' }}>أرشيف</option>
        </select>

        {{-- Sort --}}
        <select class="form-input h-9 text-xs py-0 w-auto" name="sort">
            <option value="date_desc">الأحدث أولاً</option>
            <option value="name_asc">الاسم</option>
            <option value="size_desc">الحجم</option>
        </select>

        {{-- View toggle --}}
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

    {{-- ── Result summary ───────────────────────────────────────────── --}}
    @if(isset($query) && $query)
    <p class="text-sm text-muted-foreground mb-4">
        نتائج البحث عن: <span class="font-semibold text-foreground">"{{ $query }}"</span>
        @if(isset($results)) ({{ $results->total() }} نتيجة) @endif
    </p>
    @endif

    {{-- ── Results ──────────────────────────────────────────────────── --}}
    @if(!isset($query) || !$query)
    <div class="flex flex-col items-center justify-center py-20 text-center">
        <div class="w-14 h-14 rounded-2xl bg-secondary flex items-center justify-center mb-4">
            <i data-lucide="search" class="w-7 h-7 text-muted-foreground"></i>
        </div>
        <h3 class="text-base font-semibold text-foreground mb-1">ابحث عن ملفاتك</h3>
        <p class="text-sm text-muted-foreground">أدخل اسم الملف أو المجلد في مربع البحث أعلاه</p>
    </div>

    @elseif(isset($results) && $results->count() > 0)
    <div
        :class="view === 'grid'
            ? 'grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-3'
            : 'flex flex-col gap-2'"
    >
        @foreach($results as $item)
            @if($item->type === 'folder')
                <x-folder-card :folder="$item" />
            @else
                <x-file-card :file="$item" />
            @endif
        @endforeach
    </div>
    @if($results->hasPages())
    <div class="mt-6">{{ $results->appends(request()->query())->links() }}</div>
    @endif

    @else
    <div class="flex flex-col items-center justify-center py-20 text-center">
        <div class="w-14 h-14 rounded-2xl bg-secondary flex items-center justify-center mb-4">
            <i data-lucide="file-x" class="w-7 h-7 text-muted-foreground"></i>
        </div>
        <h3 class="text-base font-semibold text-foreground mb-1">لا توجد نتائج</h3>
        <p class="text-sm text-muted-foreground">لم يتم العثور على ملفات تطابق "{{ $query }}"</p>
    </div>
    @endif

</div>

@endsection
