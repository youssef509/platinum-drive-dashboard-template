{{--
    Generic RTL Modal / Dialog
    Props:
      $id        — unique string identifier (listens for 'open-modal' event matching this id)
      $title     — dialog title (Arabic)
      $maxWidth  — Tailwind max-w-* class (default: max-w-lg)
    Slot: default — body content (form fields etc.)
    Slot: footer  — action buttons row

    Usage:
      <x-modal id="create-folder" title="إنشاء مجلد جديد">
          <x-slot:footer>
              <button class="btn-default">إنشاء</button>
              <button class="btn-outline" @click="open = false">إلغاء</button>
          </x-slot:footer>
          ... body content ...
      </x-modal>

      // Open it from anywhere:
      <button @click="$dispatch('open-modal', 'create-folder')">...</button>
--}}
@props([
    'id',
    'title'    => '',
    'maxWidth' => 'max-w-lg',
])

<div
    x-data="{ open: false }"
    x-on:open-modal.window="if ($event.detail === '{{ $id }}') open = true"
    x-on:close-modal.window="if ($event.detail === '{{ $id }}') open = false"
    @keydown.escape.window="open = false"
    x-cloak
>
    {{-- Backdrop --}}
    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm"
        @click="open = false"
    ></div>

    {{-- Panel --}}
    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 scale-95 translate-y-2"
        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 scale-100 translate-y-0"
        x-transition:leave-end="opacity-0 scale-95 translate-y-2"
        class="fixed inset-0 z-50 flex items-center justify-center p-4"
        @click.self="open = false"
    >
        <div
            dir="rtl"
            class="relative bg-card border border-border rounded-xl shadow-2xl
                   w-full {{ $maxWidth }} max-h-[90vh] overflow-y-auto"
            @click.stop
        >
            {{-- Header --}}
            <div class="flex items-center justify-between px-6 py-4 border-b border-border">
                <h2 class="text-base font-semibold text-foreground">{{ $title }}</h2>
                <button
                    @click="open = false"
                    class="btn-ghost btn-icon rounded-lg"
                    aria-label="إغلاق"
                >
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>

            {{-- Body --}}
            <div class="px-6 py-5 space-y-4">
                {{ $slot }}
            </div>

            {{-- Footer --}}
            @isset($footer)
            <div class="flex flex-row-reverse items-center gap-3 px-6 py-4 border-t border-border">
                {{ $footer }}
            </div>
            @endisset
        </div>
    </div>
</div>
