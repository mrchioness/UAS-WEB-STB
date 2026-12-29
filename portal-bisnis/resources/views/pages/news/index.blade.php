<x-app-layout title="Berita Terbaru">
    <x-page-hero
        eyebrow="Kabar Kampus"
        title="Berita &amp; Liputan STB"
        subtitle="Ikuti perkembangan terbaru kegiatan akademik, prestasi mahasiswa, serta capaian startup binaan Inkubator Bisnis."
        :breadcrumbs="[['label' => 'Berita']]"
    />

    <section class="bg-surface-low py-12 sm:py-16">
        <div class="stb-container">
            {{-- Filter & Search --}}
            <form method="GET" action="{{ route('news.index') }}" class="mb-8 flex flex-col gap-3 rounded-2xl border border-outline-variant bg-white p-4 shadow-xs sm:flex-row sm:items-center">
                <div class="relative flex-1">
                    <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-on-surface-variant" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0Z"/>
                    </svg>
                    <input
                        type="search"
                        name="q"
                        value="{{ request('q') }}"
                        placeholder="Cari judul atau ringkasan berita..."
                        class="w-full rounded-lg border border-outline-variant bg-white py-2.5 pl-10 pr-3.5 text-sm text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15"
                    >
                </div>

                <select
                    name="kategori"
                    class="w-full rounded-lg border border-outline-variant bg-white px-3.5 py-2.5 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15 sm:w-52"
                >
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category }}" @selected(request('kategori') === $category)>{{ $category }}</option>
                    @endforeach
                </select>

                <button type="submit" class="stb-btn-primary shrink-0">Cari</button>
                @if (request()->hasAny(['q', 'kategori']))
                    <a href="{{ route('news.index') }}" class="stb-btn-outline shrink-0">Reset</a>
                @endif
            </form>

            @if ($newsList->isEmpty())
                <x-empty-state
                    title="Berita tidak ditemukan"
                    description="Coba gunakan kata kunci lain atau tampilkan semua kategori berita."
                    :reset-url="route('news.index')"
                />
            @else
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($newsList as $news)
                        <x-news-card :news="$news" />
                    @endforeach
                </div>

                {{ $newsList->links() }}
            @endif
        </div>
    </section>
</x-app-layout>
