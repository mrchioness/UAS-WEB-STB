<x-app-layout title="Pengumuman">
    <x-page-hero
        eyebrow="Informasi Resmi"
        title="Pengumuman Kampus"
        subtitle="Pemberitahuan akademik, jadwal kegiatan, serta pendaftaran program Inkubator Bisnis Mahasiswa STB."
        :breadcrumbs="[['label' => 'Pengumuman']]"
    />

    <section class="bg-surface-low py-12 sm:py-16">
        <div class="stb-container">
            <div class="mb-8 flex flex-wrap items-center gap-2">
                <a
                    href="{{ route('announcements.index') }}"
                    class="rounded-full px-4 py-2 text-xs font-semibold transition-colors sm:text-sm {{ ! request('kategori') ? 'bg-primary text-white' : 'border border-outline-variant bg-white text-on-surface-variant hover:border-primary hover:text-primary' }}"
                >
                    Semua
                </a>
                @foreach ($categories as $category)
                    <a
                        href="{{ route('announcements.index', ['kategori' => $category]) }}"
                        class="rounded-full px-4 py-2 text-xs font-semibold transition-colors sm:text-sm {{ request('kategori') === $category ? 'bg-primary text-white' : 'border border-outline-variant bg-white text-on-surface-variant hover:border-primary hover:text-primary' }}"
                    >
                        {{ $category }}
                    </a>
                @endforeach
            </div>

            @if ($announcements->isEmpty())
                <x-empty-state
                    title="Belum ada pengumuman"
                    description="Tidak ditemukan pengumuman untuk kategori yang dipilih."
                    :reset-url="route('announcements.index')"
                    reset-label="Lihat Semua Pengumuman"
                />
            @else
                <div class="space-y-4">
                    @foreach ($announcements as $announcement)
                        <a
                            href="{{ route('announcements.show', $announcement) }}"
                            class="stb-card block p-5 hover:border-primary hover:shadow-sm sm:p-6"
                        >
                            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                                <div class="min-w-0 flex-1">
                                    <div class="mb-2 flex flex-wrap items-center gap-2">
                                        @if ($announcement->is_important)
                                            <x-status-badge variant="danger">Penting</x-status-badge>
                                        @endif
                                        <x-status-badge variant="info">{{ $announcement->category }}</x-status-badge>
                                    </div>
                                    <h2 class="font-display text-lg font-bold text-primary sm:text-xl">
                                        {{ $announcement->title }}
                                    </h2>
                                    <p class="mt-2 text-sm leading-relaxed text-on-surface-variant">
                                        {{ $announcement->summary }}
                                    </p>
                                </div>
                                <time class="shrink-0 font-mono text-xs font-medium text-on-surface-variant tabular-nums sm:text-right">
                                    {{ $announcement->formatted_date }}
                                </time>
                            </div>
                        </a>
                    @endforeach
                </div>

                {{ $announcements->links() }}
            @endif
        </div>
    </section>
</x-app-layout>
