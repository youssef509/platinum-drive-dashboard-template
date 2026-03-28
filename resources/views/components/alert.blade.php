{{--
    Alert / inline message box
    Props:
      $type    — 'error' | 'success' | 'warning' | 'info'
      $message — string
      $dismissible — bool (default false)
--}}
@props([
    'type'        => 'info',
    'message'     => '',
    'dismissible' => false,
])

@php
    $classes = match($type) {
        'error'   => 'alert-error',
        'success' => 'alert-success',
        'warning' => 'alert-warning',
        default   => 'alert-info',
    };
    $icon = match($type) {
        'error'   => 'alert-circle',
        'success' => 'check-circle',
        'warning' => 'alert-triangle',
        default   => 'info',
    };
@endphp

@if($message)
<div
    class="{{ $classes }}"
    @if($dismissible) x-data="{ show: true }" x-show="show" @endif
>
    <i data-lucide="{{ $icon }}" class="w-4 h-4 shrink-0 mt-0.5"></i>
    <span class="flex-1 leading-relaxed">{{ $message }}</span>
    @if($dismissible)
    <button @click="show = false" class="shrink-0 opacity-60 hover:opacity-100">
        <i data-lucide="x" class="w-3.5 h-3.5"></i>
    </button>
    @endif
</div>
@endif
