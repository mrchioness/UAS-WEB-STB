@props(['product'])

<article class="stb-card group flex h-full flex-col overflow-hidden hover:border-primary hover:shadow-md">
    <a href="{{ route('products.show', $product) }}" class="relative block aspect-[4/3] w-full overflow-hidden bg-surface-low">
        @if ($product->image_url)
            <img
                src="{{ $product->image_url }}"
                alt="{{ $product->name }}"
                loading="lazy"
                class="h-full w-full object-cover object-center transition-transform duration-300 group-hover:scale-[1.03]"
            >
        @else
            <div class="flex h-full w-full items-center justify-center bg-surface-mid text-on-surface-variant">
                <svg class="h-10 w-10" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z"/>
                </svg>
            </div>
        @endif

        <div class="absolute left-3 top-3">
            <span class="inline-flex items-center rounded-full bg-white/95 px-2.5 py-1 text-[11px] font-semibold text-primary shadow-xs backdrop-blur-xs">
                {{ $product->category }}
            </span>
        </div>

        @if ($product->stock_status === 'Pre-Order')
            <div class="absolute right-3 top-3">
                <x-status-badge variant="warning" class="shadow-xs">Pre-Order</x-status-badge>
            </div>
        @endif
    </a>

    <div class="flex flex-1 flex-col p-5">
        @if ($product->startup)
            <a
                href="{{ route('startups.show', $product->startup) }}"
                class="mb-1.5 inline-flex items-center gap-1.5 text-xs font-semibold text-secondary hover:text-primary"
            >
                <span class="inline-block h-1.5 w-1.5 rounded-full bg-accent"></span>
                <span class="truncate">{{ $product->startup->name }}</span>
            </a>
        @endif

        <h3 class="line-clamp-2 font-display text-base font-bold leading-snug text-on-surface group-hover:text-primary">
            <a href="{{ route('products.show', $product) }}">
                {{ $product->name }}
            </a>
        </h3>

        <p class="mt-2 line-clamp-2 flex-1 text-sm leading-relaxed text-on-surface-variant">
            {{ $product->description }}
        </p>

        <div class="mt-4 flex items-center justify-between gap-3 border-t border-outline-variant/80 pt-3.5">
            <div class="min-w-0">
                @if ($product->formatted_price)
                    <span class="block text-[11px] font-medium text-on-surface-variant">Harga</span>
                    <span class="font-mono text-sm font-semibold text-primary tabular-nums sm:text-base">
                        {{ $product->formatted_price }}
                    </span>
                @else
                    <span class="text-xs font-medium text-on-surface-variant">Hubungi Startup</span>
                @endif
            </div>

            <a
                href="{{ route('products.show', $product) }}"
                class="inline-flex shrink-0 items-center justify-center rounded-lg bg-primary px-3.5 py-2 text-xs font-semibold text-white transition-colors hover:bg-secondary"
            >
                Detail
            </a>
        </div>
    </div>
</article>
