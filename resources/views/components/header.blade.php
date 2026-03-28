{{--
    App header: hamburger | breadcrumb | search | notifications | theme | user
    Props:
      $breadcrumbs  — array of ['label' => '', 'url' => ''] (optional)
      $title        — string page title (optional)
--}}
@props([
    'breadcrumbs' => [],
    'title'       => '',
])

<header class="sticky top-0 z-30 bg-card/80 backdrop-blur-sm border-b border-border
               flex items-center gap-2 px-3 sm:px-6 h-14">

    {{-- ── Hamburger (mobile) ───────────────────────────────── --}}
    <button
        class="btn-ghost btn-icon lg:hidden"
        @click="$store.sidebar.toggle()"
        aria-label="القائمة"
    >
        <i data-lucide="menu" class="w-5 h-5"></i>
    </button>

    {{-- ── Breadcrumb / Page Title ──────────────────────────── --}}
    <div class="flex-1 min-w-0">
        @if(count($breadcrumbs) > 0)
            <nav aria-label="مسار التنقل" class="flex items-center gap-1 text-sm">
                @foreach($breadcrumbs as $i => $crumb)
                    @if($i > 0)
                        <i data-lucide="chevron-left" class="w-3.5 h-3.5 text-muted-foreground shrink-0"></i>
                    @endif
                    @if($loop->last)
                        <span class="font-medium text-foreground truncate">{{ $crumb['label'] }}</span>
                    @else
                        <a href="{{ $crumb['url'] }}"
                           class="text-muted-foreground hover:text-foreground transition-colors truncate">
                            {{ $crumb['label'] }}
                        </a>
                    @endif
                @endforeach
            </nav>
        @elseif($title)
            <h1 class="text-sm font-semibold text-foreground truncate">{{ $title }}</h1>
        @endif
    </div>

    {{-- ── Search bar (desktop) ────────────────────────────── --}}
    <div class="hidden sm:block w-56 lg:w-72" x-data="searchBar()">
        <div class="relative">
            <i data-lucide="search"
               class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-muted-foreground pointer-events-none"></i>
            <input
                type="text"
                x-model="query"
                x-on:input="onInput()"
                placeholder="بحث..."
                class="form-input pr-9 pl-8 h-8 text-xs"
            />
            <button
                x-show="query.length > 0"
                x-on:click="clear()"
                class="absolute left-2 top-1/2 -translate-y-1/2 text-muted-foreground hover:text-foreground"
                x-cloak
            >
                <i data-lucide="x" class="w-3.5 h-3.5"></i>
            </button>
        </div>
    </div>

    {{-- ── Notification bell ────────────────────────────────── --}}
    <x-notification-menu />

    {{-- ── Theme switcher ───────────────────────────────────── --}}
    <x-theme-switcher />

    {{-- ── User avatar menu ─────────────────────────────────── --}}
    <x-user-menu />

</header>
