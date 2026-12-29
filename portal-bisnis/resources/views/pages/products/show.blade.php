<x-app-layout :title="$product->name" :description="$product->description">
    <section class="bg-surface-low py-10 sm:py-14">
        <div class="stb-container">
            <nav aria-label="Breadcrumb" class="mb-6 flex flex-wrap items-center gap-2 text-xs text-on-surface-variant">
                <a href="{{ route('home') }}" class="hover:text-primary">Beranda</a>
                <span>/</span>
                <a href="{{ route('products.index') }}" class="hover:text-primary">Katalog Produk</a>
                <span>/</span>
                <span class="font-semibold text-primary">{{ $product->name }}</span>
            </nav>

            <div class="overflow-hidden rounded-2xl border border-outline-variant bg-white shadow-sm">
                <div class="grid grid-cols-1 lg:grid-cols-12">
                    {{-- Product Image --}}
                    <div class="relative aspect-[4/3] w-full overflow-hidden bg-surface-mid lg:col-span-6 lg:aspect-auto lg:min-h-[420px]">
                        @if ($product->image_url)
                            <img
                                src="{{ $product->image_url }}"
                                alt="{{ $product->name }}"
                                class="h-full w-full object-cover object-center"
                            >
                        @else
                            <div class="flex h-full w-full items-center justify-center text-on-surface-variant">
                                Tidak ada gambar produk
                            </div>
                        @endif
                    </div>

                    {{-- Product Info --}}
                    <div class="flex flex-col justify-between p-6 sm:p-8 lg:col-span-6 lg:p-10">
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <x-status-badge variant="info">{{ $product->category }}</x-status-badge>
                                <x-status-badge :variant="$product->stock_status === 'Tersedia' ? 'success' : 'warning'">
                                    {{ $product->stock_status }}
                                </x-status-badge>
                            </div>

                            <h1 class="mt-4 font-display text-2xl font-extrabold leading-tight text-primary sm:text-3xl">
                                {{ $product->name }}
                            </h1>

                            <div class="mt-4 rounded-xl border border-outline-variant bg-surface-low px-4 py-3">
                                <span class="block text-xs font-medium text-on-surface-variant">Harga Produk</span>
                                @if ($product->formatted_price)
                                    <p class="mt-0.5 font-mono text-2xl font-semibold text-primary tabular-nums sm:text-3xl">
                                        {{ $product->formatted_price }}
                                    </p>
                                @else
                                    <p class="mt-0.5 text-base font-semibold text-primary">
                                        Hubungi tim startup untuk informasi harga
                                    </p>
                                @endif
                            </div>

                            <div class="mt-5">
                                <h2 class="font-display text-sm font-bold uppercase tracking-wide text-primary">Deskripsi Produk</h2>
                                <p class="mt-2 text-sm leading-relaxed text-on-surface-variant sm:text-base">
                                    {{ $product->description }}
                                </p>
                            </div>

                            @if ($product->specifications)
                                <div class="mt-5">
                                    <h2 class="font-display text-sm font-bold uppercase tracking-wide text-primary">Spesifikasi &amp; Detail</h2>
                                    <ul class="mt-2 space-y-1.5 rounded-xl border border-outline-variant bg-surface-low p-4 text-sm text-on-surface-variant">
                                        @foreach (preg_split('/\R+/', trim($product->specifications)) as $spec)
                                            <li class="flex items-start gap-2">
                                                <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-accent"></span>
                                                <span>{{ $spec }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            {{-- Owner Startup Card --}}
                            @if ($product->startup)
                                <div class="mt-6 rounded-2xl border border-outline-variant bg-primary-container/40 p-4">
                                    <p class="text-[11px] font-semibold uppercase tracking-wide text-on-surface-variant">Dikembangkan Oleh</p>
                                    <div class="mt-2 flex items-center justify-between gap-3">
                                        <div class="flex min-w-0 items-center gap-3">
                                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-primary font-display text-sm font-extrabold text-white">
                                                {{ $product->startup->code }}
                                            </div>
                                            <div class="min-w-0">
                                                <p class="truncate font-display text-base font-bold text-primary">{{ $product->startup->name }}</p>
                                                <p class="truncate text-xs text-on-surface-variant">
                                                    {{ $product->startup->founder_team }}
                                                </p>
                                            </div>
                                        </div>
                                        <a href="{{ route('startups.show', $product->startup) }}" class="stb-btn-outline shrink-0 px-3.5 py-2 text-xs">
                                            Profil Startup
                                        </a>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <div class="mt-7 flex flex-wrap gap-3">
                            @if ($product->startup?->email)
                                <a href="mailto:{{ $product->startup->email }}?subject={{ rawurlencode('Pertanyaan Produk: '.$product->name) }}" class="stb-btn-primary">
                                    Hubungi Startup
                                </a>
                            @endif
                            <a href="{{ route('products.index') }}" class="stb-btn-outline">
                                Kembali ke Katalog
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            @if ($relatedProducts->isNotEmpty())
                <section class="mt-14">
                    <x-section-header
                        eyebrow="Rekomendasi"
                        title="Produk Mahasiswa Lainnya"
                        action-label="Lihat Semua"
                        :action-url="route('products.index')"
                    />
                    <div class="mt-7 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                        @foreach ($relatedProducts as $item)
                            <x-product-card :product="$item" />
                        @endforeach
                    </div>
                </section>
            @endif
        </div>
    </section>
</x-app-layout>
