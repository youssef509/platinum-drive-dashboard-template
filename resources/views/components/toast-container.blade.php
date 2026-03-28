{{--
    Toast notification container
    Alpine.js store 'toast' manages the queue.
    Toasts appear in the bottom-left corner (RTL-friendly).

    Trigger from anywhere:
      Alpine.store('toast').success('تم الحفظ بنجاح')
      Alpine.store('toast').error('حدث خطأ ما')
      Alpine.store('toast').warning('تحذير')
      Alpine.store('toast').info('معلومة')

    Or from PHP/Blade (via session):
      Alpine.store('toast').{{ session('toast_type','info') }}('{{ session('toast_message','') }}')
--}}
<div
    class="fixed bottom-4 left-4 z-[9999] flex flex-col gap-2 min-w-[280px] max-w-sm"
    x-data
    aria-live="polite"
>
    <template x-for="toast in $store.toast.items" :key="toast.id">
        <div
            x-show="true"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-4"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 translate-y-4"
            class="toast-item"
            :class="{
                'border-green-500/30': toast.type === 'success',
                'border-red-500/30':   toast.type === 'error',
                'border-orange-500/30':toast.type === 'warning',
                'border-blue-500/30':  toast.type === 'info',
            }"
        >
            {{-- Icon --}}
            <div class="shrink-0 mt-0.5">
                <i data-lucide="check-circle"    x-show="toast.type === 'success'" class="w-4 h-4 text-green-500"></i>
                <i data-lucide="alert-circle"    x-show="toast.type === 'error'"   class="w-4 h-4 text-red-500"></i>
                <i data-lucide="alert-triangle"  x-show="toast.type === 'warning'" class="w-4 h-4 text-orange-500"></i>
                <i data-lucide="info"            x-show="toast.type === 'info'"    class="w-4 h-4 text-blue-500"></i>
            </div>

            {{-- Message --}}
            <p class="flex-1 text-sm text-foreground" x-text="toast.message"></p>

            {{-- Dismiss button --}}
            <button
                @click="$store.toast.dismiss(toast.id)"
                class="shrink-0 text-muted-foreground hover:text-foreground transition-colors"
            >
                <i data-lucide="x" class="w-3.5 h-3.5"></i>
            </button>
        </div>
    </template>
</div>

{{-- Render session flash as toast on page load --}}
@if(session('toast_message'))
<script>
    document.addEventListener('alpine:initialized', () => {
        Alpine.store('toast').{{ session('toast_type', 'info') }}(
            '{{ addslashes(session('toast_message')) }}'
        );
    });
</script>
@endif
