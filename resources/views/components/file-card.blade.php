{{--
    File Card — grid or list view
    Props:
      $file  — object/array with: id, name, size, mime_type, created_at, is_starred
      $view  — 'grid' | 'list'
--}}
@props([
    'file',
    'view' => 'grid',
])

@php
    $name    = is_array($file) ? $file['name']    : $file->name;
    $size    = is_array($file) ? $file['size']    : $file->size;
    $mime    = is_array($file) ? ($file['mime_type'] ?? '') : ($file->mime_type ?? '');
    $starred = is_array($file) ? ($file['is_starred'] ?? false) : ($file->is_starred ?? false);
    $fileId  = is_array($file) ? $file['id']     : $file->id;
    $date    = is_array($file) ? ($file['created_at'] ?? '') : $file->created_at;
    $dateStr = $date instanceof \Carbon\Carbon ? $date->diffForHumans() : $date;

    // Icon color by MIME / type
    $iconColor = 'text-gray-500';
    $iconBg    = 'bg-gray-100 dark:bg-gray-800';
    $iconName  = 'file';

    if (str_starts_with($mime, 'image/')) {
        $iconColor = 'text-purple-600 dark:text-purple-400';
        $iconBg    = 'bg-purple-100 dark:bg-purple-900/20';
        $iconName  = 'image';
    } elseif (str_starts_with($mime, 'video/')) {
        $iconColor = 'text-red-600 dark:text-red-400';
        $iconBg    = 'bg-red-100 dark:bg-red-900/20';
        $iconName  = 'video';
    } elseif (str_starts_with($mime, 'audio/')) {
        $iconColor = 'text-orange-600 dark:text-orange-400';
        $iconBg    = 'bg-orange-100 dark:bg-orange-900/20';
        $iconName  = 'music';
    } elseif ($mime === 'application/pdf') {
        $iconColor = 'text-red-600 dark:text-red-400';
        $iconBg    = 'bg-red-100 dark:bg-red-900/20';
        $iconName  = 'file-text';
    } elseif (in_array($mime, ['application/zip','application/x-rar-compressed','application/x-tar','application/x-7z-compressed'])) {
        $iconColor = 'text-yellow-600 dark:text-yellow-400';
        $iconBg    = 'bg-yellow-100 dark:bg-yellow-900/20';
        $iconName  = 'archive';
    } elseif (str_starts_with($mime, 'text/') || in_array($mime, ['application/json','application/javascript'])) {
        $iconColor = 'text-blue-600 dark:text-blue-400';
        $iconBg    = 'bg-blue-100 dark:bg-blue-900/20';
        $iconName  = 'file-code';
    }
@endphp

@if($view === 'grid')
{{-- ── GRID VIEW ────────────────────────────────────────── --}}
<div
    class="group relative border border-border rounded-lg p-3 sm:p-4 bg-card
           hover:shadow-md transition-all duration-200 cursor-pointer"
    x-data="{ menuOpen: false }"
>
    {{-- Action buttons (hover reveal) --}}
    <div class="absolute top-2 left-2 flex items-center gap-1
                sm:opacity-0 sm:group-hover:opacity-100 transition-opacity duration-150">
        {{-- Star --}}
        <button
            class="btn-ghost btn-icon h-7 w-7 rounded-md"
            title="{{ $starred ? 'إزالة من المفضلة' : 'إضافة للمفضلة' }}"
            hx-post="{{ route('files.toggle-star', $fileId) }}"
            hx-swap="outerHTML"
        >
            <i data-lucide="star"
               class="w-3.5 h-3.5 {{ $starred ? 'fill-yellow-400 text-yellow-400' : 'text-muted-foreground' }}"></i>
        </button>
        {{-- More options --}}
        <div class="relative" @click.stop>
            <button
                @click="menuOpen = !menuOpen"
                class="btn-ghost btn-icon h-7 w-7 rounded-md"
                title="خيارات"
            >
                <i data-lucide="more-vertical" class="w-3.5 h-3.5"></i>
            </button>
            <div
                x-show="menuOpen"
                @click.outside="menuOpen = false"
                @keydown.escape="menuOpen = false"
                x-transition
                class="absolute left-0 mt-1 w-44 bg-card border border-border rounded-lg shadow-lg z-30 py-1"
                x-cloak
            >
                <a href="{{ route('files.download', $fileId) }}"
                   class="flex items-center gap-2 px-3 py-2 text-xs text-foreground hover:bg-accent transition-colors">
                    <i data-lucide="download" class="w-3.5 h-3.5"></i><span>تنزيل</span>
                </a>
                <button
                    @click="$dispatch('open-modal', 'share-{{ $fileId }}'); menuOpen = false"
                    class="flex items-center gap-2 w-full px-3 py-2 text-xs text-foreground hover:bg-accent transition-colors">
                    <i data-lucide="share-2" class="w-3.5 h-3.5"></i><span>مشاركة</span>
                </button>
                <button
                    @click="$dispatch('open-modal', 'rename-{{ $fileId }}'); menuOpen = false"
                    class="flex items-center gap-2 w-full px-3 py-2 text-xs text-foreground hover:bg-accent transition-colors">
                    <i data-lucide="edit-3" class="w-3.5 h-3.5"></i><span>إعادة التسمية</span>
                </button>
                <div class="border-t border-border my-1"></div>
                <button
                    @click="$dispatch('open-modal', 'delete-{{ $fileId }}'); menuOpen = false"
                    class="flex items-center gap-2 w-full px-3 py-2 text-xs text-destructive hover:bg-destructive/10 transition-colors">
                    <i data-lucide="trash-2" class="w-3.5 h-3.5"></i><span>حذف</span>
                </button>
            </div>
        </div>
    </div>

    {{-- File icon --}}
    <div class="flex flex-col items-center py-3">
        <div class="w-12 h-12 sm:w-16 sm:h-16 {{ $iconBg }} rounded-xl flex items-center justify-center mb-3">
            <i data-lucide="{{ $iconName }}" class="w-6 h-6 sm:w-8 sm:h-8 {{ $iconColor }}"></i>
        </div>
        <p class="text-xs sm:text-sm font-medium text-foreground text-center truncate w-full px-1" title="{{ $name }}">
            {{ $name }}
        </p>
        <p class="text-xs text-muted-foreground mt-0.5">{{ $size }}</p>
    </div>

    {{-- Footer: date --}}
    <div class="border-t border-border pt-2 text-center">
        <span class="text-xs text-muted-foreground">{{ $dateStr }}</span>
    </div>
</div>

@else
{{-- ── LIST VIEW ────────────────────────────────────────── --}}
<div
    class="group flex items-center gap-4 px-3 sm:px-4 py-3 border border-border rounded-lg bg-card
           hover:shadow-md transition-all duration-200 cursor-pointer"
    x-data="{ menuOpen: false }"
>
    {{-- Icon --}}
    <div class="w-9 h-9 {{ $iconBg }} rounded-lg flex items-center justify-center shrink-0">
        <i data-lucide="{{ $iconName }}" class="w-4 h-4 {{ $iconColor }}"></i>
    </div>

    {{-- Name --}}
    <div class="flex-1 min-w-0">
        <p class="text-sm font-medium text-foreground truncate" title="{{ $name }}">{{ $name }}</p>
        <p class="text-xs text-muted-foreground">{{ $size }}</p>
    </div>

    {{-- Date (hidden on mobile) --}}
    <span class="hidden sm:block text-xs text-muted-foreground shrink-0 w-28 text-left">{{ $dateStr }}</span>

    {{-- Actions --}}
    <div class="flex items-center gap-1 shrink-0">
        <button
            class="btn-ghost btn-icon h-7 w-7 rounded-md"
            title="{{ $starred ? 'إزالة من المفضلة' : 'إضافة للمفضلة' }}"
        >
            <i data-lucide="star"
               class="w-3.5 h-3.5 {{ $starred ? 'fill-yellow-400 text-yellow-400' : 'text-muted-foreground' }}"></i>
        </button>
        <div class="relative" @click.stop>
            <button @click="menuOpen = !menuOpen" class="btn-ghost btn-icon h-7 w-7 rounded-md">
                <i data-lucide="more-vertical" class="w-3.5 h-3.5"></i>
            </button>
            <div
                x-show="menuOpen"
                @click.outside="menuOpen = false"
                x-transition
                class="absolute left-0 mt-1 w-44 bg-card border border-border rounded-lg shadow-lg z-30 py-1"
                x-cloak
            >
                <a href="{{ route('files.download', $fileId) }}"
                   class="flex items-center gap-2 px-3 py-2 text-xs text-foreground hover:bg-accent transition-colors">
                    <i data-lucide="download" class="w-3.5 h-3.5"></i><span>تنزيل</span>
                </a>
                <button
                    @click="$dispatch('open-modal', 'delete-{{ $fileId }}'); menuOpen = false"
                    class="flex items-center gap-2 w-full px-3 py-2 text-xs text-destructive hover:bg-destructive/10 transition-colors">
                    <i data-lucide="trash-2" class="w-3.5 h-3.5"></i><span>حذف</span>
                </button>
            </div>
        </div>
    </div>
</div>
@endif
