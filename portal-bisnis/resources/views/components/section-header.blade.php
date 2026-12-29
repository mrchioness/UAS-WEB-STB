@props([
    'eyebrow' => null,
    'title',
    'subtitle' => null,
    'actionLabel' => null,
    'actionUrl' => null,
    'align' => 'left',
])

@php
    $isCenter = $align === 'center';
@endphp

<div class="flex flex-col gap-4 {{ $isCenter ? 'items-center text-center' : 'sm:flex-row sm:items-end sm:justify-between' }}">
    <div class="{{ $isCenter ? 'max-w-2xl' : 'max-w-2xl' }}">
        @if ($eyebrow)
            <x-status-badge variant="warning" class="mb-3">
                {{ $eyebrow }}
            </x-status-badge>
        @endif
        <h2 class="font-display text-2xl font-extrabold tracking-tight text-primary sm:text-3xl">
            {{ $title }}
        </h2>
        @if ($subtitle)
            <p class="mt-2 text-sm leading-relaxed text-on-surface-variant sm:text-base">
                {{ $subtitle }}
            </p>
        @endif
    </div>

    @if ($actionLabel && $actionUrl)
        <a href="{{ $actionUrl }}" class="stb-btn-outline shrink-0 self-start sm:self-auto">
            <span>{{ $actionLabel }}</span>
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/>
            </svg>
        </a>
    @endif
</div>
