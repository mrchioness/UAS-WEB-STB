<x-app-layout title="Katalog Produk Mahasiswa">
    <x-page-hero
        eyebrow="Inkubator Bisnis STB"
        title="Katalog Produk Mahasiswa"
        subtitle="Produk inovatif dan layanan kreatif hasil pengembangan startup binaan Sekolah Tinggi Bisnis yang siap dikenal masyarakat."
        :breadcrumbs="[['label' => 'Katalog Produk']]"
    />

    <section class="bg-surface-low py-10 sm:py-14">
        <div class="stb-container">
            {{-- Signature Stitch Tab Switcher --}}
            <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <x-incubator-tabs active="products" :total-startups="$totalStartups" :total-products="$totalProducts" />

                <p class="text-xs text-on-surface-variant sm:text-sm">
                    Menampilkan <span class="font-mono font-semibold text-primary tabular-nums">{{ $products->total() }}</span> produk mahasiswa
                </p>
            </div>

            {{-- Search & Filter Bar --}}
            <form method="GET" action="{{ route('products.index') }}" class="mb-8 rounded-2xl border border-outline-variant bg-white p-4 shadow-xs">
                <div class="grid grid-cols-1 gap-3 md:grid-cols-12">
                    <div class="relative md:col-span-5">
                        <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-on-surface-variant" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0Z"/>
                        </svg>
                        <input
                            type="search"
                            name="q"
                            value="{{ request('q') }}"
                            placeholder="Cari nama produk atau deskripsi..."
                            class="w-full rounded-lg border border-outline-variant bg-white py-2.5 pl-10 pr-3.5 text-sm text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15"
                        >
                    </div>

                    <div class="md:col-span-3">
                        <select
                            name="kategori"
                            class="w-full rounded-lg border border-outline-variant bg-white px-3.5 py-2.5 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15"
                        >
                            <option value="">Semua Kategori</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category }}" @selected(request('kategori') === $category)>{{ $category }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="md:col-span-2">
                        <select
                            name="startup"
                            class="w-full rounded-lg border border-outline-variant bg-white px-3.5 py-2.5 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15"
                        >
                            <option value="">Semua Startup</option>
                            @foreach ($startupOptions as $option)
                                <option value="{{ $option->slug }}" @selected(request('startup') === $option->slug)>{{ $option->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex gap-2 md:col-span-2">
                        <button type="submit" class="stb-btn-primary flex-1">Filter</button>
                        @if (request()->hasAny(['q', 'kategori', 'startup']))
                            <a href="{{ route('products.index') }}" class="stb-btn-outline px-3" title="Reset Filter" aria-label="Reset filter">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
                                </svg>
                            </a>
                        @endif
                    </div>
                </div>
            </form>

            {{-- Product Grid --}}
            @if ($products->isEmpty())
                <x-empty-state
                    title="Produk tidak ditemukan"
                    description="Tidak ada produk mahasiswa yang sesuai dengan filter pencarian Anda."
                    :reset-url="route('products.index')"
                    reset-label="Tampilkan Semua Produk"
                />
            @else
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($products as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>

                {{ $products->links() }}
            @endif
        </div>
    </section>
</x-app-layout>
