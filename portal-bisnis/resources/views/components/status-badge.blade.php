@props([
    'variant' => 'info',
    'label' => null,
])

@php
    $classes = match ($variant) {
        'success' => 'bg-success-container text-on-success-container',
        'warning' => 'bg-accent-container text-on-accent-container',
        'danger' => 'bg-error-container text-on-error-container',
        'solid-navy' => 'bg-primary text-white',
        'solid-accent' => 'bg-accent text-primary',
        default => 'bg-primary-container text-on-primary-container',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold leading-none {$classes}"]) }}>
    {{ $label ?? $slot }}
</span>
