<x-app-layout title="Fasilitas Kampus">
    <x-page-hero
        eyebrow="Lingkungan Kampus"
        title="Fasilitas Kampus &amp; Inkubator"
        subtitle="Sarana pembelajaran modern, ruang kolaborasi startup, dan laboratorium yang mendukung produktivitas mahasiswa."
        :breadcrumbs="[['label' => 'Fasilitas']]"
    />

    <section class="bg-surface-low py-12 sm:py-16">
        <div class="stb-container">
            {{-- Filter Kategori --}}
            <div class="mb-8 flex flex-wrap items-center gap-2">
                <a
                    href="{{ route('facilities.index') }}"
                    class="rounded-full px-4 py-2 text-xs font-semibold transition-colors sm:text-sm {{ ! request('kategori') ? 'bg-primary text-white' : 'border border-outline-variant bg-white text-on-surface-variant hover:border-primary hover:text-primary' }}"
                >
                    Semua Kategori
                </a>
                @foreach ($categories as $category)
                    <a
                        href="{{ route('facilities.index', ['kategori' => $category]) }}"
                        class="rounded-full px-4 py-2 text-xs font-semibold transition-colors sm:text-sm {{ request('kategori') === $category ? 'bg-primary text-white' : 'border border-outline-variant bg-white text-on-surface-variant hover:border-primary hover:text-primary' }}"
                    >
                        {{ $category }}
                    </a>
                @endforeach
            </div>

            @if ($facilities->isEmpty())
                <x-empty-state
                    title="Fasilitas tidak ditemukan"
                    description="Belum ada fasilitas pada kategori yang dipilih."
                    :reset-url="route('facilities.index')"
                    reset-label="Tampilkan Semua Fasilitas"
                />
            @else
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($facilities as $facility)
                        <article class="stb-card flex h-full flex-col overflow-hidden hover:border-primary hover:shadow-md">
                            <div class="relative aspect-[4/3] w-full overflow-hidden bg-surface-mid">
                                @if ($facility->image_url)
                                    <img
                                        src="{{ $facility->image_url }}"
                                        alt="{{ $facility->name }}"
                                        loading="lazy"
                                        class="h-full w-full object-cover object-center"
                                    >
                                @endif
                                <div class="absolute left-3 top-3">
                                    <x-status-badge variant="solid-navy">{{ $facility->category }}</x-status-badge>
                                </div>
                            </div>
                            <div class="flex flex-1 flex-col p-5">
                                <h2 class="font-display text-lg font-bold text-primary">{{ $facility->name }}</h2>
                                <p class="mt-2 flex-1 text-sm leading-relaxed text-on-surface-variant">
                                    {{ $facility->description }}
                                </p>
                                <div class="mt-4 flex flex-wrap items-center justify-between gap-2 border-t border-outline-variant/70 pt-3 text-xs text-on-surface-variant">
                                    <span>{{ $facility->location ?? 'Kampus Terpadu STB' }}</span>
                                    @if ($facility->capacity)
                                        <span class="font-mono font-medium text-primary">{{ $facility->capacity }}</span>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                {{ $facilities->links() }}
            @endif
        </div>
    </section>
</x-app-layout>
