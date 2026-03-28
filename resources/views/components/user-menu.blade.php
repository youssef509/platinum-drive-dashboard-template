{{-- User avatar dropdown: Profile, Settings, Logout --}}
<div
    x-data="{ open: false }"
    class="relative"
    @keydown.escape="open = false"
    @click.outside="open = false"
>
    {{-- Avatar button --}}
    <button
        @click="open = !open"
        class="flex items-center gap-2 rounded-lg px-2 py-1.5 hover:bg-accent transition-colors"
        aria-label="قائمة المستخدم"
    >
        {{-- Avatar circle --}}
        <div class="w-8 h-8 rounded-full bg-primary/20 flex items-center justify-center shrink-0">
            @auth
                @if(auth()->user()->avatar)
                    <img src="{{ asset('storage/' . auth()->user()->avatar) }}"
                         alt="{{ auth()->user()->name }}"
                         class="w-full h-full rounded-full object-cover">
                @else
                    <span class="text-sm font-bold text-primary">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </span>
                @endif
            @endauth
        </div>
        {{-- Name (hidden on very small screens) --}}
        <span class="hidden sm:block text-sm font-medium text-foreground max-w-[100px] truncate">
            @auth{{ auth()->user()->name }}@endauth
        </span>
        <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-muted-foreground hidden sm:block"></i>
    </button>

    {{-- Dropdown menu --}}
    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-100"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-75"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        class="absolute left-0 mt-2 w-52 bg-card border border-border rounded-xl shadow-xl z-50 py-1"
        x-cloak
    >
        {{-- User info header --}}
        <div class="px-4 py-3 border-b border-border">
            @auth
            <div class="text-sm font-medium text-foreground truncate">{{ auth()->user()->name }}</div>
            <div class="text-xs text-muted-foreground truncate">{{ auth()->user()->email }}</div>
            @endauth
        </div>

        {{-- Links --}}
        <a href="{{ route('profile.index') }}"
           @click="open = false"
           class="flex items-center gap-2 px-4 py-2 text-sm text-foreground hover:bg-accent transition-colors">
            <i data-lucide="user" class="w-4 h-4 text-muted-foreground"></i>
            <span>الملف الشخصي</span>
        </a>
        <a href="{{ route('settings.index') }}"
           @click="open = false"
           class="flex items-center gap-2 px-4 py-2 text-sm text-foreground hover:bg-accent transition-colors">
            <i data-lucide="settings" class="w-4 h-4 text-muted-foreground"></i>
            <span>الإعدادات</span>
        </a>

        <div class="border-t border-border my-1"></div>

        {{-- Logout --}}
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button
                type="submit"
                class="flex items-center gap-2 w-full px-4 py-2 text-sm text-destructive hover:bg-destructive/10 transition-colors"
            >
                <i data-lucide="log-out" class="w-4 h-4"></i>
                <span>تسجيل الخروج</span>
            </button>
        </form>
    </div>
</div>
