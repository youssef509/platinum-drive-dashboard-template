{{--
    Sidebar component
    RTL-first: fixed to the RIGHT side on desktop.
    Slides in from the right on mobile (Alpine.js).
--}}
@php
    $navItems = [
        ['route' => 'files.index',         'icon' => 'folder',        'label' => 'الملفات'],
        ['route' => 'search.index',        'icon' => 'search',        'label' => 'البحث'],
        ['route' => 'shared.index',        'icon' => 'share-2',       'label' => 'المشاركة'],
        ['route' => 'favorites.index',     'icon' => 'star',          'label' => 'المفضلة'],
        ['route' => 'upload.index',        'icon' => 'upload',        'label' => 'رفع الملفات'],
        ['route' => 'trash.index',         'icon' => 'trash-2',       'label' => 'سلة المهملات'],
    ];
    $accountItems = [
        ['route' => 'profile.index',       'icon' => 'user',          'label' => 'الملف الشخصي'],
        ['route' => 'settings.index',      'icon' => 'settings',      'label' => 'الإعدادات'],
        ['route' => 'help.index',          'icon' => 'help-circle',   'label' => 'المساعدة'],
    ];
@endphp

<aside
    id="app-sidebar"
    :class="$store.sidebar.open ? 'translate-x-0' : 'translate-x-full lg:translate-x-0'"
    class="fixed top-0 right-0 h-full w-64 z-50 flex flex-col
           bg-card border-l border-border
           transition-transform duration-300 ease-in-out"
>
    {{-- ── Brand / Logo ─────────────────────────────────────── --}}
    <div class="flex items-center gap-3 px-4 py-5 border-b border-border">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group flex-1 min-w-0">
            <div class="w-9 h-9 shrink-0 rounded-xl bg-primary flex items-center justify-center
                        group-hover:scale-110 transition-transform duration-200">
                <i data-lucide="hard-drive" class="w-5 h-5 text-primary-foreground"></i>
            </div>
            <div class="min-w-0">
                <div class="text-sm font-bold text-foreground truncate">Platinum Drive</div>
                <div class="text-xs text-muted-foreground truncate">منصة إدارة الملفات</div>
            </div>
        </a>
        {{-- Close button (mobile only) --}}
        <button
            class="lg:hidden btn-ghost btn-icon rounded-lg"
            @click="$store.sidebar.close()"
            aria-label="إغلاق القائمة"
        >
            <i data-lucide="x" class="w-4 h-4"></i>
        </button>
    </div>

    {{-- ── Scrollable nav area ──────────────────────────────── --}}
    <nav class="flex-1 overflow-y-auto py-3 px-2 space-y-1">

        {{-- Admin section (only for admin role) --}}
        @if(auth()->check() && auth()->user()->role === 'admin')
        <div class="mb-3">
            <div class="px-3 py-2 mb-1">
                <span class="text-xs font-medium text-muted-foreground uppercase tracking-wider">الإدارة</span>
            </div>
            <a
                href="{{ route('admin.index') }}"
                class="{{ request()->routeIs('admin.*')
                    ? 'sidebar-item-active'
                    : 'sidebar-item' }}
                    border border-primary/20 bg-primary/5"
            >
                <i data-lucide="shield" class="w-4 h-4 shrink-0"></i>
                <span>لوحة الإدارة</span>
            </a>
        </div>
        <div class="border-t border-border mb-2"></div>
        @endif

        {{-- Dashboard --}}
        <a
            href="{{ route('dashboard') }}"
            class="{{ request()->routeIs('dashboard') ? 'sidebar-item-active' : 'sidebar-item' }}"
        >
            <i data-lucide="home" class="w-4 h-4 shrink-0"></i>
            <span>الرئيسية</span>
        </a>

        {{-- Main nav items --}}
        @foreach($navItems as $item)
        <a
            href="{{ route($item['route']) }}"
            class="{{ request()->routeIs($item['route']) ? 'sidebar-item-active' : 'sidebar-item' }}"
        >
            <i data-lucide="{{ $item['icon'] }}" class="w-4 h-4 shrink-0"></i>
            <span>{{ $item['label'] }}</span>
        </a>
        @endforeach

        {{-- Account section --}}
        <div class="pt-3 mt-3 border-t border-border">
            <div class="section-title mb-2">الحساب</div>
            @foreach($accountItems as $item)
            <a
                href="{{ route($item['route']) }}"
                class="{{ request()->routeIs($item['route']) ? 'sidebar-item-active' : 'sidebar-item' }}"
            >
                <i data-lucide="{{ $item['icon'] }}" class="w-4 h-4 shrink-0"></i>
                <span>{{ $item['label'] }}</span>
            </a>
            @endforeach
        </div>

    </nav>

    {{-- ── Sidebar footer: glassmorphism clock card ─────────── --}}
    <div class="p-3 border-t border-border">
        <div class="glass-card" x-data="liveClock()" x-init="init()">
            <div class="flex items-center justify-between">
                <div class="text-center">
                    <div class="text-xs text-muted-foreground mb-0.5">الوقت</div>
                    <div class="text-base font-bold text-foreground tabular-nums" x-text="time">--:--</div>
                </div>
                <div class="w-px h-8 bg-border"></div>
                <div class="text-center">
                    <div class="text-xs text-muted-foreground mb-0.5">التاريخ</div>
                    <div class="text-xs font-medium text-foreground tabular-nums" x-text="date">--/--/----</div>
                </div>
            </div>
        </div>

        {{-- Logged-in user mini info --}}
        @auth
        <div class="flex items-center gap-2 mt-3 px-1">
            <div class="w-7 h-7 rounded-full bg-primary/20 flex items-center justify-center shrink-0">
                <span class="text-xs font-bold text-primary">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
            </div>
            <div class="flex-1 min-w-0">
                <div class="text-xs font-medium text-foreground truncate">{{ auth()->user()->name }}</div>
                <div class="text-xs text-muted-foreground truncate">{{ auth()->user()->email }}</div>
            </div>
        </div>
        @endauth
    </div>
</aside>
