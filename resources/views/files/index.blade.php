@extends('layouts.app')

@section('title', 'الملفات')

@php
    $breadcrumbItems = [['label' => 'الرئيسية', 'url' => route('dashboard')], ['label' => 'الملفات', 'url' => route('files.index')]];
    if (isset($currentFolder)) {
        $breadcrumbItems[] = ['label' => $currentFolder->name, 'url' => route('files.show', $currentFolder->id)];
    }
    $breadcrumbs = $breadcrumbItems;
@endphp

@section('content')

{{-- ── Toolbar ─────────────────────────────────────────────────── --}}
<div
    class="flex flex-wrap items-center gap-2 mb-5"
    x-data="fileView()"
>
    {{-- Breadcrumb path (folder drill-down) --}}
    <div class="flex-1 min-w-0">
        @if(isset($currentFolder))
        <nav class="flex items-center gap-1 text-sm">
            <a href="{{ route('files.index') }}" class="text-muted-foreground hover:text-foreground transition-colors">
                <i data-lucide="home" class="w-4 h-4 inline-block"></i>
            </a>
            @foreach($folderPath ?? [] as $crumb)
            <i data-lucide="chevron-left" class="w-3.5 h-3.5 text-muted-foreground shrink-0"></i>
            <a href="{{ route('files.show', $crumb->id) }}"
               class="text-muted-foreground hover:text-foreground transition-colors truncate">
                {{ $crumb->name }}
            </a>
            @endforeach
            <i data-lucide="chevron-left" class="w-3.5 h-3.5 text-muted-foreground shrink-0"></i>
            <span class="font-medium text-foreground truncate">{{ $currentFolder->name }}</span>
        </nav>
        @else
        <h2 class="text-base font-semibold text-foreground">جميع الملفات</h2>
        @endif
    </div>

    {{-- Sort + Filter --}}
    <div class="flex items-center gap-2">
        <select class="form-input h-8 text-xs py-0 pr-3" name="sort">
            <option value="date_desc">الأحدث أولاً</option>
            <option value="date_asc">الأقدم أولاً</option>
            <option value="name_asc">الاسم (أ-ي)</option>
            <option value="size_desc">الأكبر حجماً</option>
        </select>
        <select class="form-input h-8 text-xs py-0 pr-3" name="type">
            <option value="">جميع الأنواع</option>
            <option value="image">صور</option>
            <option value="video">فيديو</option>
            <option value="audio">صوت</option>
            <option value="document">مستندات</option>
            <option value="archive">أرشيف</option>
        </select>
    </div>

    {{-- View toggle --}}
    <div class="flex items-center border border-border rounded-lg overflow-hidden">
        <button
            @click="setView('grid')"
            :class="view === 'grid' ? 'bg-primary text-primary-foreground' : 'bg-card text-muted-foreground hover:bg-accent'"
            class="px-2.5 py-1.5 transition-colors"
            title="عرض شبكي"
        >
            <i data-lucide="layout-grid" class="w-4 h-4"></i>
        </button>
        <button
            @click="setView('list')"
            :class="view === 'list' ? 'bg-primary text-primary-foreground' : 'bg-card text-muted-foreground hover:bg-accent'"
            class="px-2.5 py-1.5 transition-colors"
            title="عرض قائمة"
        >
            <i data-lucide="list" class="w-4 h-4"></i>
        </button>
    </div>

    {{-- Create folder --}}
    <button
        @click="$dispatch('open-modal', 'create-folder')"
        class="btn-outline btn-sm gap-1"
    >
        <i data-lucide="folder-plus" class="w-3.5 h-3.5"></i>
        <span class="hidden sm:inline">مجلد جديد</span>
    </button>

    {{-- Upload button --}}
    <a href="{{ route('upload.index') }}" class="btn-default btn-sm gap-1">
        <i data-lucide="upload" class="w-3.5 h-3.5"></i>
        <span class="hidden sm:inline">رفع</span>
    </a>

    {{-- Content grid / list --}}
    <div class="w-full mt-4">
        @if((isset($folders) && $folders->count() > 0) || (isset($files) && $files->count() > 0))

            {{-- Folders section --}}
            @if(isset($folders) && $folders->count() > 0)
            <h3 class="section-title mb-2">المجلدات</h3>
            <div
                :class="view === 'grid'
                    ? 'grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-3'
                    : 'flex flex-col gap-2'"
                class="mb-6"
            >
                @foreach($folders as $folder)
                <template x-if="view === 'grid'">
                    <x-folder-card :folder="$folder" view="grid" />
                </template>
                <template x-if="view === 'list'">
                    <x-folder-card :folder="$folder" view="list" />
                </template>
                @endforeach
            </div>
            @endif

            {{-- Files section --}}
            @if(isset($files) && $files->count() > 0)
            <h3 class="section-title mb-2">الملفات</h3>
            <div
                :class="view === 'grid'
                    ? 'grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-3'
                    : 'flex flex-col gap-2'"
            >
                @foreach($files as $file)
                <template x-if="view === 'grid'">
                    <x-file-card :file="$file" view="grid" />
                </template>
                <template x-if="view === 'list'">
                    <x-file-card :file="$file" view="list" />
                </template>
                @endforeach
            </div>
            @endif

            {{-- Pagination --}}
            @if(isset($files) && $files->hasPages())
            <div class="mt-6">{{ $files->links() }}</div>
            @endif

        @else
        {{-- Empty state --}}
        <div class="flex flex-col items-center justify-center py-20 text-center">
            <div class="w-16 h-16 rounded-2xl bg-secondary flex items-center justify-center mb-4">
                <i data-lucide="folder-open" class="w-8 h-8 text-muted-foreground"></i>
            </div>
            <h3 class="text-base font-semibold text-foreground mb-1">المجلد فارغ</h3>
            <p class="text-sm text-muted-foreground mb-5 max-w-xs">
                ابدأ برفع ملفاتك أو إنشاء مجلد جديد لتنظيم ملفاتك
            </p>
            <div class="flex gap-3">
                <a href="{{ route('upload.index') }}" class="btn-default btn-sm">
                    <i data-lucide="upload" class="w-3.5 h-3.5"></i>
                    رفع الملفات
                </a>
                <button @click="$dispatch('open-modal', 'create-folder')" class="btn-outline btn-sm">
                    <i data-lucide="folder-plus" class="w-3.5 h-3.5"></i>
                    مجلد جديد
                </button>
            </div>
        </div>
        @endif
    </div>
</div>

{{-- ── Dialogs ──────────────────────────────────────────────────── --}}
@push('modals')

{{-- Create Folder Dialog --}}
<x-modal id="create-folder" title="إنشاء مجلد جديد">
    <form method="POST" action="{{ route('folders.store') }}" class="space-y-4">
        @csrf
        @if(isset($currentFolder))
        <input type="hidden" name="parent_id" value="{{ $currentFolder->id }}" />
        @endif
        <div>
            <label for="folder_name" class="form-label">اسم المجلد</label>
            <input
                id="folder_name"
                type="text"
                name="name"
                placeholder="مجلد جديد"
                required
                class="form-input"
                autofocus
            />
        </div>
        <x-slot:footer>
            <button type="submit" class="btn-default">إنشاء</button>
            <button type="button" class="btn-outline" @click="$dispatch('close-modal', 'create-folder')">إلغاء</button>
        </x-slot:footer>
    </form>
</x-modal>

@endpush

@endsection
