@props(['news'])

<article class="stb-card group flex h-full flex-col overflow-hidden hover:border-primary hover:shadow-md">
    <a href="{{ route('news.show', $news) }}" class="relative block aspect-[16/10] w-full overflow-hidden bg-surface-low">
        @if ($news->image_url)
            <img
                src="{{ $news->image_url }}"
                alt="{{ $news->title }}"
                loading="lazy"
                class="h-full w-full object-cover object-center transition-transform duration-300 group-hover:scale-[1.03]"
            >
        @else
            <div class="flex h-full w-full items-center justify-center bg-primary-container text-primary/40">
                <svg class="h-10 w-10" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 0 1-2.25 2.25M16.5 7.5V18a2.25 2.25 0 0 0 2.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 0 0 2.25 2.25h13.5"/>
                </svg>
            </div>
        @endif
    </a>

    <div class="flex flex-1 flex-col p-5">
        <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
            <x-status-badge variant="warning">{{ $news->category }}</x-status-badge>
            <time datetime="{{ ($news->published_at ?? $news->created_at)?->toDateString() }}" class="font-mono text-xs font-medium text-on-surface-variant tabular-nums">
                {{ $news->formatted_date }}
            </time>
        </div>

        <h3 class="line-clamp-2 font-display text-lg font-bold leading-snug text-on-surface group-hover:text-primary">
            <a href="{{ route('news.show', $news) }}">
                {{ $news->title }}
            </a>
        </h3>

        <p class="mt-2.5 line-clamp-3 flex-1 text-sm leading-relaxed text-on-surface-variant">
            {{ $news->excerpt }}
        </p>

        <a href="{{ route('news.show', $news) }}" class="mt-4 inline-flex items-center gap-1.5 text-sm font-semibold text-primary transition-colors hover:text-accent-hover">
            <span>Baca Selengkapnya</span>
            <svg class="h-4 w-4 transition-transform duration-150 group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/>
            </svg>
        </a>
    </div>
</article>
