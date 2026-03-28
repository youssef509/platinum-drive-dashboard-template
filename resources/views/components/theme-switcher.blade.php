{{-- Three-way theme toggle: Light ☀️ | Dark 🌙 | System 💻 --}}
<div
    x-data="{ open: false }"
    class="relative"
    @keydown.escape="open = false"
    @click.outside="open = false"
>
    <button
        @click="open = !open"
        class="btn-ghost btn-icon rounded-lg"
        :aria-label="$store.theme.current === 'light' ? 'وضع نهاري' :
                     $store.theme.current === 'dark'  ? 'وضع ليلي'  : 'وضع النظام'"
    >
        <i data-lucide="sun"     class="w-4 h-4" x-show="$store.theme.current === 'light'" x-cloak></i>
        <i data-lucide="moon"    class="w-4 h-4" x-show="$store.theme.current === 'dark'"  x-cloak></i>
        <i data-lucide="monitor" class="w-4 h-4" x-show="$store.theme.current === 'system'" x-cloak></i>
    </button>

    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-100"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-75"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        class="absolute left-0 mt-2 w-40 bg-card border border-border rounded-lg shadow-lg z-50 py-1"
        x-cloak
    >
        <button
            @click="$store.theme.set('light'); open = false"
            :class="$store.theme.current === 'light' ? 'bg-accent text-accent-foreground' : 'text-foreground'"
            class="flex items-center gap-2 w-full px-3 py-2 text-sm hover:bg-accent hover:text-accent-foreground transition-colors"
        >
            <i data-lucide="sun" class="w-4 h-4"></i>
            <span>نهاري</span>
        </button>
        <button
            @click="$store.theme.set('dark'); open = false"
            :class="$store.theme.current === 'dark' ? 'bg-accent text-accent-foreground' : 'text-foreground'"
            class="flex items-center gap-2 w-full px-3 py-2 text-sm hover:bg-accent hover:text-accent-foreground transition-colors"
        >
            <i data-lucide="moon" class="w-4 h-4"></i>
            <span>ليلي</span>
        </button>
        <button
            @click="$store.theme.set('system'); open = false"
            :class="$store.theme.current === 'system' ? 'bg-accent text-accent-foreground' : 'text-foreground'"
            class="flex items-center gap-2 w-full px-3 py-2 text-sm hover:bg-accent hover:text-accent-foreground transition-colors"
        >
            <i data-lucide="monitor" class="w-4 h-4"></i>
            <span>النظام</span>
        </button>
    </div>
</div>
