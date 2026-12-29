@props(['startup'])

@php
    $isAccentAvatar = ($startup->id % 2) === 0;
@endphp

<article class="stb-card group flex h-full flex-col overflow-hidden hover:border-primary hover:shadow-md">
    {{-- Cover Image with Status Pill --}}
    <div class="relative aspect-[16/10] w-full overflow-hidden bg-surface-low">
        @if ($startup->image_url)
            <img
                src="{{ $startup->image_url }}"
                alt="{{ $startup->name }}"
                loading="lazy"
                class="h-full w-full object-cover object-center transition-transform duration-300 group-hover:scale-[1.03]"
            >
        @else
            <div class="flex h-full w-full items-center justify-center bg-primary-container font-display text-3xl font-extrabold text-primary">
                {{ $startup->code }}
            </div>
        @endif

        <div class="absolute right-3 top-3">
            <x-status-badge :variant="$startup->status_variant" class="shadow-xs backdrop-blur-xs">
                {{ $startup->status }}
            </x-status-badge>
        </div>
    </div>

    {{-- Card Body --}}
    <div class="flex flex-1 flex-col p-5">
        <div class="flex items-start gap-3">
            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl font-display text-sm font-extrabold tracking-tight shadow-xs {{ $isAccentAvatar ? 'bg-accent text-primary' : 'bg-primary text-white' }}">
                @if ($startup->logo_url)
                    <img src="{{ $startup->logo_url }}" alt="Logo {{ $startup->name }}" class="h-full w-full rounded-xl object-cover">
                @else
                    {{ $startup->code }}
                @endif
            </div>
            <div class="min-w-0 flex-1">
                <h3 class="truncate font-display text-lg font-bold text-on-surface group-hover:text-primary">
                    <a href="{{ route('startups.show', $startup) }}" class="focus:outline-none">
                        {{ $startup->name }}
                    </a>
                </h3>
                <p class="mt-0.5 truncate text-xs font-medium text-on-surface-variant">
                    {{ $startup->category }} · {{ $startup->batch }}
                </p>
            </div>
        </div>

        <p class="mt-3.5 line-clamp-3 flex-1 text-sm leading-relaxed text-on-surface-variant">
            {{ $startup->description }}
        </p>

        <div class="mt-4 flex items-center justify-between gap-2 border-t border-outline-variant/70 pt-3.5 text-xs text-on-surface-variant">
            <span class="truncate font-medium">Tim: {{ Str::before($startup->founder_team, ',') }}@if (str_contains($startup->founder_team, ',')) dkk.@endif</span>
            <span class="shrink-0 font-mono font-medium text-primary tabular-nums">
                {{ $startup->products_count ?? $startup->products()->count() }} produk
            </span>
        </div>

        <a
            href="{{ route('startups.show', $startup) }}"
            class="stb-btn-primary mt-4 w-full"
        >
            <span>Lihat Detail</span>
            <svg class="h-4 w-4 transition-transform duration-150 group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/>
            </svg>
        </a>
    </div>
</article>
