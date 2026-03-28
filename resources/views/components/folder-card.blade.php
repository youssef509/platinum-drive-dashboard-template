{{--
    Folder Card — grid or list view
    Props:
      $folder — object/array with: id, name, item_count, created_at, is_starred
      $view   — 'grid' | 'list'
--}}
@props([
    'folder',
    'view' => 'grid',
])

@php
    $name       = is_array($folder) ? $folder['name']        : $folder->name;
    $itemCount  = is_array($folder) ? ($folder['item_count'] ?? 0) : ($folder->item_count ?? 0);
    $starred    = is_array($folder) ? ($folder['is_starred'] ?? false) : ($folder->is_starred ?? false);
    $folderId   = is_array($folder) ? $folder['id']          : $folder->id;
    $date       = is_array($folder) ? ($folder['created_at'] ?? '') : $folder->created_at;
    $dateStr    = $date instanceof \Carbon\Carbon ? $date->diffForHumans() : $date;
@endphp

@if($view === 'grid')
{{-- ── GRID VIEW ────────────────────────────────────────── --}}
<div
    class="group relative border border-border rounded-lg p-3 sm:p-4 bg-card
           hover:shadow-md transition-all duration-200 cursor-pointer"
    x-data="{ menuOpen: false }"
    onclick="window.location = '{{ route('files.show', $folderId) }}'"
>
    {{-- Action buttons --}}
    <div class="absolute top-2 left-2 flex items-center gap-1
                sm:opacity-0 sm:group-hover:opacity-100 transition-opacity duration-150"
         @click.stop>
        <button class="btn-ghost btn-icon h-7 w-7 rounded-md" title="{{ $starred ? 'إزالة من المفضلة' : 'إضافة للمفضلة' }}">
            <i data-lucide="star"
               class="w-3.5 h-3.5 {{ $starred ? 'fill-yellow-400 text-yellow-400' : 'text-muted-foreground' }}"></i>
        </button>
        <div class="relative">
            <button @click.stop="menuOpen = !menuOpen" class="btn-ghost btn-icon h-7 w-7 rounded-md">
                <i data-lucide="more-vertical" class="w-3.5 h-3.5"></i>
            </button>
            <div
                x-show="menuOpen"
                @click.outside="menuOpen = false"
                x-transition
                class="absolute left-0 mt-1 w-44 bg-card border border-border rounded-lg shadow-lg z-30 py-1"
                x-cloak
                @click.stop
            >
                <button
                    @click="$dispatch('open-modal', 'rename-folder-{{ $folderId }}'); menuOpen = false"
                    class="flex items-center gap-2 w-full px-3 py-2 text-xs text-foreground hover:bg-accent transition-colors">
                    <i data-lucide="edit-3" class="w-3.5 h-3.5"></i><span>إعادة التسمية</span>
                </button>
                <div class="border-t border-border my-1"></div>
                <button
                    @click="$dispatch('open-modal', 'delete-folder-{{ $folderId }}'); menuOpen = false"
                    class="flex items-center gap-2 w-full px-3 py-2 text-xs text-destructive hover:bg-destructive/10 transition-colors">
                    <i data-lucide="trash-2" class="w-3.5 h-3.5"></i><span>حذف المجلد</span>
                </button>
            </div>
        </div>
    </div>

    {{-- Folder icon --}}
    <div class="flex flex-col items-center py-3">
        <div class="w-12 h-12 sm:w-16 sm:h-16 bg-blue-50 dark:bg-blue-950/20 rounded-xl flex items-center justify-center mb-3">
            <i data-lucide="folder" class="w-6 h-6 sm:w-8 sm:h-8 text-blue-500"></i>
        </div>
        <p class="text-xs sm:text-sm font-medium text-foreground text-center truncate w-full px-1" title="{{ $name }}">
            {{ $name }}
        </p>
        <p class="text-xs text-muted-foreground mt-0.5">{{ $itemCount }} عنصر</p>
    </div>

    <div class="border-t border-border pt-2 text-center">
        <span class="text-xs text-muted-foreground">{{ $dateStr }}</span>
    </div>
</div>

@else
{{-- ── LIST VIEW ────────────────────────────────────────── --}}
<a
    href="{{ route('files.show', $folderId) }}"
    class="group flex items-center gap-4 px-3 sm:px-4 py-3 border border-border rounded-lg bg-card
           hover:shadow-md transition-all duration-200"
    x-data="{ menuOpen: false }"
>
    <div class="w-9 h-9 bg-blue-50 dark:bg-blue-950/20 rounded-lg flex items-center justify-center shrink-0">
        <i data-lucide="folder" class="w-4 h-4 text-blue-500"></i>
    </div>
    <div class="flex-1 min-w-0">
        <p class="text-sm font-medium text-foreground truncate" title="{{ $name }}">{{ $name }}</p>
        <p class="text-xs text-muted-foreground">{{ $itemCount }} عنصر</p>
    </div>
    <span class="hidden sm:block text-xs text-muted-foreground shrink-0 w-28 text-left">{{ $dateStr }}</span>
    <div class="flex items-center gap-1 shrink-0" @click.prevent>
        <button class="btn-ghost btn-icon h-7 w-7 rounded-md">
            <i data-lucide="star"
               class="w-3.5 h-3.5 {{ $starred ? 'fill-yellow-400 text-yellow-400' : 'text-muted-foreground' }}"></i>
        </button>
        <div class="relative">
            <button @click.stop="menuOpen = !menuOpen" class="btn-ghost btn-icon h-7 w-7 rounded-md">
                <i data-lucide="more-vertical" class="w-3.5 h-3.5"></i>
            </button>
            <div
                x-show="menuOpen"
                @click.outside="menuOpen = false"
                x-transition
                class="absolute left-0 mt-1 w-44 bg-card border border-border rounded-lg shadow-lg z-30 py-1"
                x-cloak
                @click.stop
            >
                <button
                    @click="$dispatch('open-modal', 'delete-folder-{{ $folderId }}'); menuOpen = false"
                    class="flex items-center gap-2 w-full px-3 py-2 text-xs text-destructive hover:bg-destructive/10 transition-colors">
                    <i data-lucide="trash-2" class="w-3.5 h-3.5"></i><span>حذف</span>
                </button>
            </div>
        </div>
    </div>
</a>
@endif
