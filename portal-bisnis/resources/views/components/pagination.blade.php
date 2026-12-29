@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi halaman" class="mt-10 flex flex-col items-center justify-between gap-4 border-t border-outline-variant pt-6 sm:flex-row">
        <p class="text-xs text-on-surface-variant sm:text-sm">
            Menampilkan
            <span class="font-mono font-semibold text-primary tabular-nums">{{ $paginator->firstItem() }}</span>
            –
            <span class="font-mono font-semibold text-primary tabular-nums">{{ $paginator->lastItem() }}</span>
            dari
            <span class="font-mono font-semibold text-primary tabular-nums">{{ $paginator->total() }}</span>
            data
        </p>

        <div class="inline-flex items-center gap-1.5">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <span class="inline-flex h-9 items-center justify-center rounded-lg border border-outline-variant bg-surface-low px-3 text-xs font-semibold text-outline cursor-not-allowed">
                    Sebelumnya
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex h-9 items-center justify-center rounded-lg border border-outline-variant bg-white px-3 text-xs font-semibold text-primary transition-colors hover:border-primary hover:bg-primary-container">
                    Sebelumnya
                </a>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="inline-flex h-9 w-9 items-center justify-center text-xs text-on-surface-variant">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page" class="inline-flex h-9 min-w-9 items-center justify-center rounded-lg bg-primary px-2.5 font-mono text-xs font-semibold text-white tabular-nums">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $url }}" class="inline-flex h-9 min-w-9 items-center justify-center rounded-lg border border-outline-variant bg-white px-2.5 font-mono text-xs font-semibold text-primary transition-colors hover:border-primary hover:bg-primary-container tabular-nums">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex h-9 items-center justify-center rounded-lg border border-outline-variant bg-white px-3 text-xs font-semibold text-primary transition-colors hover:border-primary hover:bg-primary-container">
                    Berikutnya
                </a>
            @else
                <span class="inline-flex h-9 items-center justify-center rounded-lg border border-outline-variant bg-surface-low px-3 text-xs font-semibold text-outline cursor-not-allowed">
                    Berikutnya
                </span>
            @endif
        </div>
    </nav>
@endif
