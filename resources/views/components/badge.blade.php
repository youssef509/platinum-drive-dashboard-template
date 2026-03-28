{{--
    Badge / pill
    Props:
      $type  — 'default' | 'success' | 'warning' | 'destructive' | 'info'
      $label — string
--}}
@props([
    'type'  => 'default',
    'label' => '',
])

@php
    $cls = match($type) {
        'success'     => 'badge-success',
        'warning'     => 'badge-warning',
        'destructive' => 'badge-destructive',
        'info'        => 'badge-info',
        default       => 'badge-default',
    };
@endphp

<span class="{{ $cls }}">{{ $label }}{{ $slot }}</span>
