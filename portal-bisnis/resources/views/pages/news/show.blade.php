<x-app-layout :title="$news->title" :description="$news->excerpt">
    <section class="bg-surface-low py-10 sm:py-14">
        <div class="stb-container">
            <nav aria-label="Breadcrumb" class="mb-6 flex flex-wrap items-center gap-2 text-xs text-on-surface-variant">
                <a href="{{ route('home') }}" class="hover:text-primary">Beranda</a>
                <span>/</span>
                <a href="{{ route('news.index') }}" class="hover:text-primary">Berita</a>
                <span>/</span>
                <span class="font-semibold text-primary line-clamp-1">{{ $news->title }}</span>
            </nav>

            <article class="mx-auto max-w-4xl overflow-hidden rounded-2xl border border-outline-variant bg-white shadow-sm">
                @if ($news->image_url)
                    <div class="aspect-[16/9] w-full overflow-hidden bg-surface-mid">
                        <img
                            src="{{ $news->image_url }}"
                            alt="{{ $news->title }}"
                            class="h-full w-full object-cover object-center"
                        >
                    </div>
                @endif

                <div class="p-6 sm:p-10">
                    <div class="flex flex-wrap items-center gap-3">
                        <x-status-badge variant="warning">{{ $news->category }}</x-status-badge>
                        <time class="font-mono text-xs font-medium text-on-surface-variant tabular-nums">
                            {{ $news->formatted_date }}
                        </time>
                        <span class="text-xs text-on-surface-variant">· {{ $news->author_name }}</span>
                    </div>

                    <h1 class="mt-4 font-display text-2xl font-extrabold leading-tight tracking-tight text-primary sm:text-4xl">
                        {{ $news->title }}
                    </h1>

                    <p class="mt-4 border-l-4 border-accent pl-4 text-base font-medium leading-relaxed text-on-surface-variant">
                        {{ $news->excerpt }}
                    </p>

                    <div class="mt-7 space-y-4 text-sm leading-relaxed text-on-surface sm:text-base">
                        @foreach (preg_split('/\R{2,}/', trim($news->content)) as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    </div>

                    <div class="mt-8 border-t border-outline-variant pt-6">
                        <a href="{{ route('news.index') }}" class="stb-btn-outline">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m6 6-6-6 6-6"/>
                            </svg>
                            <span>Kembali ke Daftar Berita</span>
                        </a>
                    </div>
                </div>
            </article>

            @if ($relatedNews->isNotEmpty())
                <div class="mt-14">
                    <h2 class="font-display text-2xl font-extrabold text-primary">Berita Lainnya</h2>
                    <div class="mt-6 grid grid-cols-1 gap-6 md:grid-cols-3">
                        @foreach ($relatedNews as $item)
                            <x-news-card :news="$item" />
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
</x-app-layout>
