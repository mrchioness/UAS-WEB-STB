<x-app-layout :title="$announcement->title" :description="$announcement->summary">
    <section class="bg-surface-low py-10 sm:py-14">
        <div class="stb-container">
            <nav aria-label="Breadcrumb" class="mb-6 flex flex-wrap items-center gap-2 text-xs text-on-surface-variant">
                <a href="{{ route('home') }}" class="hover:text-primary">Beranda</a>
                <span>/</span>
                <a href="{{ route('announcements.index') }}" class="hover:text-primary">Pengumuman</a>
                <span>/</span>
                <span class="font-semibold text-primary line-clamp-1">{{ $announcement->title }}</span>
            </nav>

            <div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
                <article class="rounded-2xl border border-outline-variant bg-white p-6 shadow-sm sm:p-10 lg:col-span-8">
                    <div class="flex flex-wrap items-center gap-2.5">
                        @if ($announcement->is_important)
                            <x-status-badge variant="danger">Penting</x-status-badge>
                        @endif
                        <x-status-badge variant="info">{{ $announcement->category }}</x-status-badge>
                        <time class="font-mono text-xs font-medium text-on-surface-variant tabular-nums">
                            {{ $announcement->formatted_date }}
                        </time>
                    </div>

                    <h1 class="mt-4 font-display text-2xl font-extrabold leading-tight text-primary sm:text-3xl">
                        {{ $announcement->title }}
                    </h1>

                    <p class="mt-4 rounded-xl bg-accent-container/60 p-4 text-sm font-medium text-on-accent-container">
                        {{ $announcement->summary }}
                    </p>

                    <div class="mt-6 space-y-4 text-sm leading-relaxed text-on-surface sm:text-base">
                        @foreach (preg_split('/\R{2,}/', trim($announcement->content)) as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    </div>

                    <div class="mt-8 border-t border-outline-variant pt-6">
                        <a href="{{ route('announcements.index') }}" class="stb-btn-outline">
                            Kembali ke Pengumuman
                        </a>
                    </div>
                </article>

                <aside class="lg:col-span-4">
                    <div class="rounded-2xl border border-outline-variant bg-white p-5 shadow-xs">
                        <h2 class="font-display text-base font-bold text-primary">Pengumuman Lainnya</h2>
                        <div class="mt-4 divide-y divide-outline-variant">
                            @foreach ($otherAnnouncements as $item)
                                <a href="{{ route('announcements.show', $item) }}" class="block py-3 transition-colors hover:text-primary">
                                    <time class="font-mono text-[11px] text-on-surface-variant tabular-nums">{{ $item->formatted_date }}</time>
                                    <p class="mt-1 line-clamp-2 text-sm font-semibold text-on-surface">{{ $item->title }}</p>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>
</x-app-layout>
