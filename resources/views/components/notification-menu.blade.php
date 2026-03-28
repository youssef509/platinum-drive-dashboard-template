{{--
    Notification bell with unread badge + dropdown list
    Pass $notifications (Collection) and $unreadCount (int) from controller
    or use defaults for preview
--}}
@props([
    'notifications' => [],
    'unreadCount'   => 0,
])

<div
    x-data="notificationMenu()"
    class="relative"
    @keydown.escape="close()"
    @click.outside="close()"
>
    {{-- Bell button --}}
    <button
        @click="open = !open"
        class="btn-ghost btn-icon rounded-lg relative"
        aria-label="الإشعارات"
    >
        <i data-lucide="bell" class="w-4 h-4"></i>
        @if($unreadCount > 0)
        <span class="absolute -top-1 -left-1 min-w-[16px] h-4 px-1 bg-destructive text-destructive-foreground
                     rounded-full text-[10px] font-bold flex items-center justify-center">
            {{ $unreadCount > 99 ? '99+' : $unreadCount }}
        </span>
        @endif
    </button>

    {{-- Dropdown --}}
    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-100"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-75"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        class="absolute left-0 mt-2 w-80 bg-card border border-border rounded-xl shadow-xl z-50 overflow-hidden"
        x-cloak
    >
        {{-- Header --}}
        <div class="flex items-center justify-between px-4 py-3 border-b border-border">
            <div class="flex items-center gap-2">
                <span class="text-sm font-semibold text-foreground">الإشعارات</span>
                @if($unreadCount > 0)
                <span class="badge-info">{{ $unreadCount }} جديد</span>
                @endif
            </div>
            <a href="{{ route('notifications.index') }}"
               class="text-xs text-muted-foreground hover:text-foreground transition-colors">
                عرض الكل
            </a>
        </div>

        {{-- Notification list --}}
        <div class="max-h-80 overflow-y-auto">
            @forelse($notifications as $notif)
            <div
                class="flex items-start gap-3 px-4 py-3 hover:bg-accent/50 transition-colors border-b border-border last:border-0
                       {{ !$notif->read_at ? 'bg-primary/5' : '' }}"
            >
                {{-- Icon --}}
                <div class="w-8 h-8 shrink-0 rounded-full bg-secondary flex items-center justify-center mt-0.5">
                    <i data-lucide="{{ $notif->icon ?? 'bell' }}" class="w-3.5 h-3.5 text-muted-foreground"></i>
                </div>
                {{-- Content --}}
                <div class="flex-1 min-w-0">
                    <p class="text-xs text-foreground leading-relaxed">{{ $notif->message }}</p>
                    <p class="text-xs text-muted-foreground mt-0.5">
                        {{ $notif->created_at->diffForHumans() }}
                    </p>
                </div>
                {{-- Unread dot --}}
                @if(!$notif->read_at)
                <div class="w-2 h-2 rounded-full bg-primary shrink-0 mt-1.5"></div>
                @endif
            </div>
            @empty
            <div class="flex flex-col items-center justify-center py-10 text-center px-4">
                <i data-lucide="bell-off" class="w-8 h-8 text-muted-foreground mb-3"></i>
                <p class="text-sm text-muted-foreground">لا توجد إشعارات</p>
            </div>
            @endforelse
        </div>
    </div>
</div>
