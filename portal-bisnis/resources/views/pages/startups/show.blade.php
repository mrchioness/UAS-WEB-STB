<x-app-layout :title="$startup->name" :description="$startup->description">
    <section class="bg-surface-low py-10 sm:py-14">
        <div class="stb-container">
            <nav aria-label="Breadcrumb" class="mb-6 flex flex-wrap items-center gap-2 text-xs text-on-surface-variant">
                <a href="{{ route('home') }}" class="hover:text-primary">Beranda</a>
                <span>/</span>
                <a href="{{ route('startups.index') }}" class="hover:text-primary">Startup Mahasiswa</a>
                <span>/</span>
                <span class="font-semibold text-primary">{{ $startup->name }}</span>
            </nav>

            {{-- Main Profile Card --}}
            <div class="overflow-hidden rounded-2xl border border-outline-variant bg-white shadow-sm">
                <div class="grid grid-cols-1 lg:grid-cols-12">
                    <div class="relative aspect-[16/10] w-full overflow-hidden bg-surface-mid lg:col-span-6 lg:aspect-auto lg:min-h-[380px]">
                        @if ($startup->image_url)
                            <img
                                src="{{ $startup->image_url }}"
                                alt="{{ $startup->name }}"
                                class="h-full w-full object-cover object-center"
                            >
                        @else
                            <div class="flex h-full w-full items-center justify-center bg-primary-container font-display text-5xl font-extrabold text-primary">
                                {{ $startup->code }}
                            </div>
                        @endif

                        <div class="absolute right-4 top-4">
                            <x-status-badge :variant="$startup->status_variant" class="shadow-sm">
                                {{ $startup->status }}
                            </x-status-badge>
                        </div>
                    </div>

                    <div class="flex flex-col justify-between p-6 sm:p-8 lg:col-span-6 lg:p-10">
                        <div>
                            <div class="flex items-start gap-4">
                                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-primary font-display text-lg font-extrabold text-white shadow-xs">
                                    @if ($startup->logo_url)
                                        <img src="{{ $startup->logo_url }}" alt="Logo {{ $startup->name }}" class="h-full w-full rounded-2xl object-cover">
                                    @else
                                        {{ $startup->code }}
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <p class="text-xs font-semibold uppercase tracking-wide text-accent-hover">
                                        {{ $startup->category }} · {{ $startup->batch }}
                                    </p>
                                    <h1 class="mt-1 font-display text-2xl font-extrabold leading-tight text-primary sm:text-3xl">
                                        {{ $startup->name }}
                                    </h1>
                                </div>
                            </div>

                            <p class="mt-5 text-sm leading-relaxed text-on-surface sm:text-base">
                                {{ $startup->description }}
                            </p>

                            <dl class="mt-6 grid grid-cols-1 gap-4 rounded-xl border border-outline-variant bg-surface-low p-4 text-sm sm:grid-cols-2">
                                <div>
                                    <dt class="text-xs font-semibold uppercase tracking-wide text-on-surface-variant">Pendiri / Tim Mahasiswa</dt>
                                    <dd class="mt-1 font-semibold text-on-surface">{{ $startup->founder_team }}</dd>
                                </div>
                                <div>
                                    <dt class="text-xs font-semibold uppercase tracking-wide text-on-surface-variant">Status Pengembangan</dt>
                                    <dd class="mt-1">
                                        <x-status-badge :variant="$startup->status_variant">{{ $startup->status }}</x-status-badge>
                                    </dd>
                                </div>
                                <div>
                                    <dt class="text-xs font-semibold uppercase tracking-wide text-on-surface-variant">Jumlah Produk</dt>
                                    <dd class="mt-1 font-mono font-semibold text-primary tabular-nums">{{ $startup->products->count() }} Produk Terdaftar</dd>
                                </div>
                                @if ($startup->email)
                                    <div>
                                        <dt class="text-xs font-semibold uppercase tracking-wide text-on-surface-variant">Kontak Tim</dt>
                                        <dd class="mt-1 font-mono text-xs text-primary break-all sm:text-sm">{{ $startup->email }}</dd>
                                    </div>
                                @endif
                            </dl>
                        </div>

                        <div class="mt-6 flex flex-wrap gap-3">
                            @if ($startup->products->isNotEmpty())
                                <a href="#produk-startup" class="stb-btn-primary">
                                    Lihat Produk Startup ({{ $startup->products->count() }})
                                </a>
                            @endif
                            <a href="{{ route('startups.index') }}" class="stb-btn-outline">
                                Kembali ke Direktori
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Full Story --}}
                @if ($startup->story)
                    <div class="border-t border-outline-variant bg-white p-6 sm:p-10">
                        <h2 class="font-display text-xl font-extrabold text-primary sm:text-2xl">
                            Tentang Usaha &amp; Perjalanan Inkubasi
                        </h2>
                        <div class="mt-4 max-w-4xl space-y-4 text-sm leading-relaxed text-on-surface-variant sm:text-base">
                            @foreach (preg_split('/\R{2,}/', trim($startup->story)) as $paragraph)
                                <p>{{ $paragraph }}</p>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            {{-- Products from this Startup --}}
            <section id="produk-startup" class="mt-14 scroll-mt-24">
                <x-section-header
                    eyebrow="Produk Terkait"
                    :title="'Katalog Produk dari '.$startup->name"
                    subtitle="Seluruh produk fisik maupun layanan digital yang dikembangkan oleh tim startup ini."
                />

                @if ($startup->products->isEmpty())
                    <div class="mt-6">
                        <x-empty-state
                            title="Belum ada produk terdaftar"
                            description="Startup ini sedang dalam tahap pengembangan produk dan belum memublikasikan katalog."
                        />
                    </div>
                @else
                    <div class="mt-7 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($startup->products as $product)
                            <x-product-card :product="$product" />
                        @endforeach
                    </div>
                @endif
            </section>

            {{-- Other Startups --}}
            @if ($otherStartups->isNotEmpty())
                <section class="mt-16 border-t border-outline-variant pt-12">
                    <x-section-header
                        eyebrow="Eksplorasi Lainnya"
                        title="Startup Binaan Lainnya"
                        action-label="Semua Startup"
                        :action-url="route('startups.index')"
                    />
                    <div class="mt-7 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($otherStartups as $item)
                            <x-startup-card :startup="$item" />
                        @endforeach
                    </div>
                </section>
            @endif
        </div>
    </section>
</x-app-layout>
