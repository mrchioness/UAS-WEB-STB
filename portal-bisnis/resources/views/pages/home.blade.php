<x-app-layout title="Beranda">
    {{-- 1. HERO SECTION --}}
    <section class="relative overflow-hidden bg-primary text-white">
        <img
            src="{{ asset('images/hero-campus.jpg') }}"
            alt="Kampus Sekolah Tinggi Bisnis dan pusat inovasi mahasiswa"
            class="absolute inset-0 h-full w-full object-cover object-center opacity-30"
        >
        <div class="absolute inset-0 bg-gradient-to-r from-[#0B203B]/95 via-primary/90 to-primary/70"></div>

        <div class="stb-container relative py-14 sm:py-20 lg:py-24">
            <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12">
                <div class="lg:col-span-7">
                    <x-status-badge variant="solid-accent" class="mb-5">
                        Sekolah Tinggi Bisnis · Project Inovasi
                    </x-status-badge>

                    <h1 class="font-display text-3xl font-extrabold leading-[1.15] tracking-tight text-white sm:text-5xl lg:text-[54px]">
                        Mencetak Pemimpin Bisnis &amp; <span class="text-accent">Startup Mahasiswa</span> Berdaya Saing
                    </h1>

                    <p class="mt-5 max-w-2xl text-sm leading-relaxed text-white/85 sm:text-base lg:text-lg">
                        Portal resmi Sekolah Tinggi Bisnis yang mengintegrasikan keunggulan akademik, informasi kampus, serta ekosistem Inkubator Bisnis Mahasiswa dan katalog produk inovatif siap pasar.
                    </p>

                    <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:flex-wrap">
                        <a href="{{ route('startups.index') }}" class="stb-btn-accent px-6 py-3">
                            <span>Jelajahi Startup</span>
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/>
                            </svg>
                        </a>
                        <a href="{{ route('products.index') }}" class="stb-btn-ghost-light px-6 py-3">
                            <span>Lihat Katalog Produk</span>
                        </a>
                    </div>
                </div>

                {{-- Hero Stats Panel --}}
                <div class="lg:col-span-5">
                    <div class="grid grid-cols-2 gap-3 sm:gap-4">
                        <div class="rounded-2xl border border-white/15 bg-white/10 p-5 backdrop-blur-sm">
                            <p class="font-mono text-3xl font-semibold text-accent tabular-nums sm:text-4xl">{{ $stats['startups'] }}</p>
                            <p class="mt-1.5 text-xs font-semibold uppercase tracking-wide text-white/80">Startup Binaan</p>
                            <p class="mt-1 text-xs text-white/65">{{ $stats['commercial_startups'] }} sudah komersial</p>
                        </div>
                        <div class="rounded-2xl border border-white/15 bg-white/10 p-5 backdrop-blur-sm">
                            <p class="font-mono text-3xl font-semibold text-white tabular-nums sm:text-4xl">{{ $stats['products'] }}</p>
                            <p class="mt-1.5 text-xs font-semibold uppercase tracking-wide text-white/80">Produk Mahasiswa</p>
                            <p class="mt-1 text-xs text-white/65">Terbuka untuk publik</p>
                        </div>
                        <div class="rounded-2xl border border-white/15 bg-white/10 p-5 backdrop-blur-sm">
                            <p class="font-mono text-3xl font-semibold text-white tabular-nums sm:text-4xl">{{ $stats['programs'] }}</p>
                            <p class="mt-1.5 text-xs font-semibold uppercase tracking-wide text-white/80">Program Studi</p>
                            <p class="mt-1 text-xs text-white/65">Berorientasi industri</p>
                        </div>
                        <div class="rounded-2xl border border-white/15 bg-white/10 p-5 backdrop-blur-sm">
                            <p class="font-mono text-3xl font-semibold text-accent tabular-nums sm:text-4xl">{{ $stats['facilities'] }}</p>
                            <p class="mt-1.5 text-xs font-semibold uppercase tracking-wide text-white/80">Fasilitas Kampus</p>
                            <p class="mt-1 text-xs text-white/65">Ruang kolaborasi aktif</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. SAMBUTAN INSTITUSI --}}
    <section class="bg-white py-14 sm:py-20">
        <div class="stb-container">
            <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12 lg:gap-12">
                <div class="lg:col-span-5">
                    <div class="relative overflow-hidden rounded-2xl border border-outline-variant bg-surface-low shadow-sm">
                        <img
                            src="{{ asset('images/campus-welcome.jpg') }}"
                            alt="Suasana atrium dan literasi Sekolah Tinggi Bisnis"
                            loading="lazy"
                            class="aspect-[4/3] w-full object-cover object-center"
                        >
                    </div>
                </div>

                <div class="lg:col-span-7">
                    <x-status-badge variant="warning" class="mb-3">
                        Sambutan Institusi
                    </x-status-badge>
                    <h2 class="font-display text-2xl font-extrabold tracking-tight text-primary sm:text-3xl">
                        Menjembatani Ilmu Bisnis dengan Ekosistem Wirausaha Nyata
                    </h2>
                    <p class="mt-4 text-sm leading-relaxed text-on-surface-variant sm:text-base">
                        Selamat datang di <strong class="font-semibold text-on-surface">STB – Business &amp; Innovation Portal</strong>. Sebagai perguruan tinggi yang berfokus pada pengembangan talenta bisnis dan kewirausahaan, Sekolah Tinggi Bisnis berkomitmen menghadirkan pendidikan yang relevan dengan perubahan industri sekaligus memberi ruang nyata bagi mahasiswa untuk membangun usaha rintisan.
                    </p>
                    <p class="mt-3 text-sm leading-relaxed text-on-surface-variant sm:text-base">
                        Melalui Inkubator Bisnis Mahasiswa dan Katalog Produk ini, masyarakat, calon mahasiswa, serta mitra industri dapat mengenal lebih dekat karya inovatif sivitas akademika kami—mulai dari gagasan awal hingga produk komersial.
                    </p>

                    <div class="mt-6 flex flex-wrap items-center gap-4 border-t border-outline-variant pt-5">
                        <div>
                            <p class="font-display text-sm font-bold text-primary">Dr. Hendra Wijaya, M.M.</p>
                            <p class="text-xs text-on-surface-variant">Ketua Sekolah Tinggi Bisnis</p>
                        </div>
                        <a href="{{ route('profile') }}" class="stb-btn-outline ml-auto">
                            <span>Profil Lengkap</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. VISI & MISI --}}
    <section class="border-y border-outline-variant bg-surface-low py-14 sm:py-20">
        <div class="stb-container">
            <x-section-header
                eyebrow="Arah & Tujuan"
                title="Visi dan Misi Institusi"
                subtitle="Landasan akademik yang memadukan kepemimpinan bisnis beretika dengan inovasi kewirausahaan mahasiswa."
                align="center"
            />

            <div class="mt-10 grid grid-cols-1 gap-6 lg:grid-cols-12">
                <article class="flex flex-col justify-between rounded-2xl bg-primary p-7 text-white shadow-sm sm:p-8 lg:col-span-5">
                    <div>
                        <span class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-accent text-primary">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                            </svg>
                        </span>
                        <h3 class="mt-5 font-display text-2xl font-extrabold text-white">Visi</h3>
                        <p class="mt-3 text-sm leading-relaxed text-white/85 sm:text-base">
                            Menjadi perguruan tinggi bisnis terkemuka yang melahirkan profesional, inovator, dan wirausaha berdampak berbasis ekosistem inkubasi yang adaptif terhadap perkembangan ekonomi digital nasional maupun global.
                        </p>
                    </div>
                    <p class="mt-6 border-t border-white/15 pt-4 text-xs font-semibold uppercase tracking-wider text-accent">
                        Unggul · Inovatif · Berintegritas
                    </p>
                </article>

                <article class="rounded-2xl border border-outline-variant bg-white p-7 shadow-sm sm:p-8 lg:col-span-7">
                    <div class="flex items-center gap-3">
                        <span class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-primary-container text-primary">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z"/>
                            </svg>
                        </span>
                        <h3 class="font-display text-2xl font-extrabold text-primary">Misi Utama</h3>
                    </div>

                    <ul class="mt-6 space-y-4">
                        @foreach ([
                            'Menyelenggarakan pendidikan tinggi bisnis berbasis kurikulum praktis, riset terapan, dan literasi digital terkini.',
                            'Mengembangkan Inkubator Bisnis Mahasiswa untuk mendampingi validasi ide, pembuatan produk, hingga komersialisasi startup.',
                            'Membangun jejaring kemitraan strategis dengan dunia usaha, industri kreatif, komunitas UMKM, dan pemangku kepentingan.',
                            'Mendorong hilirisasi karya dan produk mahasiswa yang bernilai ekonomi serta memberi manfaat nyata bagi masyarakat.',
                        ] as $idx => $mission)
                            <li class="flex items-start gap-3.5">
                                <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-accent-container font-mono text-xs font-semibold text-on-accent-container tabular-nums">
                                    {{ $idx + 1 }}
                                </span>
                                <p class="text-sm leading-relaxed text-on-surface-variant sm:text-base">{{ $mission }}</p>
                            </li>
                        @endforeach
                    </ul>
                </article>
            </div>
        </div>
    </section>

    {{-- 4. MODUL KHUSUS: HIGHLIGHT STARTUP MAHASISWA --}}
    <section class="bg-white py-14 sm:py-20">
        <div class="stb-container">
            <x-section-header
                eyebrow="Inkubator Bisnis STB"
                title="Highlight Startup Mahasiswa"
                subtitle="Usaha rintisan pilihan binaan kampus yang sedang bertumbuh dari tahap inkubasi awal, MVP, hingga komersial."
                action-label="Semua Startup"
                :action-url="route('startups.index')"
            />

            <div class="mt-8 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($featuredStartups as $startup)
                    <x-startup-card :startup="$startup" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- 5. MODUL KHUSUS: DAFTAR PRODUK MAHASISWA --}}
    <section class="border-y border-outline-variant bg-surface-low py-14 sm:py-20">
        <div class="stb-container">
            <x-section-header
                eyebrow="Katalog Karya"
                title="Produk Unggulan Mahasiswa"
                subtitle="Jelajahi produk fisik maupun layanan digital yang diproduksi langsung oleh tim startup Sekolah Tinggi Bisnis."
                action-label="Lihat Katalog Lengkap"
                :action-url="route('products.index')"
            />

            <div class="mt-8 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($featuredProducts as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- 6. PROGRAM STUDI --}}
    <section class="bg-white py-14 sm:py-20">
        <div class="stb-container">
            <x-section-header
                eyebrow="Akademik"
                title="Program Studi Unggulan"
                subtitle="Kurikulum terintegrasi yang memadukan teori manajemen modern dan praktik kewirausahaan sejak semester awal."
                action-label="Lihat Semua Prodi"
                :action-url="route('programs.index')"
            />

            <div class="mt-8 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($studyPrograms as $program)
                    <article class="stb-card flex h-full flex-col p-6 hover:border-primary hover:shadow-sm">
                        <div class="flex items-center justify-between gap-2">
                            <span class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-primary-container text-primary">
                                @if ($program->icon === 'chart')
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.5 9 7.5l4 4 8-8M21 9V3.5h-5.5"/></svg>
                                @elseif ($program->icon === 'globe')
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M3.6 9h16.8M3.6 15h16.8M12 3a15 15 0 0 1 0 18M12 3a15 15 0 0 0 0 18"/></svg>
                                @elseif ($program->icon === 'rocket')
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.59 14.37a6 6 0 0 1-5.84 7.38v-4.8m5.84-2.58a14.98 14.98 0 0 0 6.16-12.12A14.98 14.98 0 0 0 9.631 8.41m5.96 5.96a14.926 14.926 0 0 1-5.841 2.58m-.119-8.54a6 6 0 0 0-7.381 5.84h4.8m2.581-5.84a14.927 14.927 0 0 0-2.58 5.84m2.699 2.7c-.103.021-.207.041-.311.06a15.09 15.09 0 0 1-2.448-2.448 14.9 14.9 0 0 1 .06-.312m-2.24 2.39a4.493 4.493 0 0 0-1.757 4.306 4.493 4.493 0 0 0 4.306-1.758M16.5 9a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0Z"/></svg>
                                @else
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 0 0 .75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 0 0-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0 1 12 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 0 1-.673-.38m0 0A2.18 2.18 0 0 1 3 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 0 1 3.413-.387m7.5 0V5.25A2.25 2.25 0 0 0 13.5 3h-3a2.25 2.25 0 0 0-2.25 2.25v.894m7.5 0a48.667 48.667 0 0 0-7.5 0"/></svg>
                                @endif
                            </span>
                            <x-status-badge variant="success">{{ $program->degree }} · {{ $program->accreditation }}</x-status-badge>
                        </div>

                        <h3 class="mt-4 font-display text-lg font-bold text-primary">{{ $program->name }}</h3>
                        <p class="mt-2 line-clamp-3 flex-1 text-sm leading-relaxed text-on-surface-variant">
                            {{ $program->description }}
                        </p>
                        <p class="mt-4 border-t border-outline-variant/70 pt-3 font-mono text-xs text-on-surface-variant">
                            {{ $program->duration }}
                        </p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 7. BERITA TERBARU & PENGUMUMAN --}}
    <section class="border-y border-outline-variant bg-surface-low py-14 sm:py-20">
        <div class="stb-container">
            <div class="grid grid-cols-1 gap-10 lg:grid-cols-12">
                {{-- Berita Terbaru --}}
                <div class="lg:col-span-8">
                    <x-section-header
                        eyebrow="Kabar Kampus"
                        title="Berita Terbaru"
                        action-label="Semua Berita"
                        :action-url="route('news.index')"
                    />

                    <div class="mt-7 grid grid-cols-1 gap-6 md:grid-cols-3">
                        @foreach ($latestNews as $news)
                            <x-news-card :news="$news" />
                        @endforeach
                    </div>
                </div>

                {{-- Pengumuman --}}
                <div class="lg:col-span-4">
                    <div class="flex items-end justify-between gap-3">
                        <div>
                            <x-status-badge variant="info" class="mb-3">Agenda &amp; Info</x-status-badge>
                            <h2 class="font-display text-2xl font-extrabold tracking-tight text-primary">
                                Pengumuman
                            </h2>
                        </div>
                        <a href="{{ route('announcements.index') }}" class="text-sm font-semibold text-primary hover:text-accent-hover">
                            Lihat Semua
                        </a>
                    </div>

                    <div class="mt-7 divide-y divide-outline-variant overflow-hidden rounded-2xl border border-outline-variant bg-white shadow-xs">
                        @foreach ($latestAnnouncements as $announcement)
                            <a href="{{ route('announcements.show', $announcement) }}" class="block p-4 transition-colors hover:bg-primary-container/40 sm:p-5">
                                <div class="mb-2 flex items-center justify-between gap-2">
                                    @if ($announcement->is_important)
                                        <x-status-badge variant="danger">Penting</x-status-badge>
                                    @else
                                        <x-status-badge variant="info">{{ $announcement->category }}</x-status-badge>
                                    @endif
                                    <time class="font-mono text-[11px] font-medium text-on-surface-variant tabular-nums">
                                        {{ $announcement->formatted_date }}
                                    </time>
                                </div>
                                <h3 class="line-clamp-2 font-display text-sm font-bold leading-snug text-on-surface">
                                    {{ $announcement->title }}
                                </h3>
                                <p class="mt-1 line-clamp-2 text-xs leading-relaxed text-on-surface-variant">
                                    {{ $announcement->summary }}
                                </p>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 8. FASILITAS KAMPUS --}}
    <section class="bg-white py-14 sm:py-20">
        <div class="stb-container">
            <x-section-header
                eyebrow="Lingkungan Belajar"
                title="Fasilitas Kampus &amp; Inkubator"
                subtitle="Sarana modern yang dirancang untuk menunjang perkuliahan, riset bisnis, serta kolaborasi lintas startup."
                action-label="Semua Fasilitas"
                :action-url="route('facilities.index')"
            />

            <div class="mt-8 grid grid-cols-1 gap-6 md:grid-cols-3">
                @foreach ($facilities as $facility)
                    <article class="stb-card overflow-hidden hover:border-primary hover:shadow-md">
                        <div class="relative aspect-[4/3] w-full overflow-hidden bg-surface-low">
                            @if ($facility->image_url)
                                <img
                                    src="{{ $facility->image_url }}"
                                    alt="{{ $facility->name }}"
                                    loading="lazy"
                                    class="h-full w-full object-cover object-center"
                                >
                            @endif
                            <div class="absolute left-3 top-3">
                                <span class="inline-flex items-center rounded-full bg-primary/90 px-2.5 py-1 text-[11px] font-semibold text-white backdrop-blur-xs">
                                    {{ $facility->category }}
                                </span>
                            </div>
                        </div>
                        <div class="p-5">
                            <h3 class="font-display text-lg font-bold text-primary">{{ $facility->name }}</h3>
                            <p class="mt-2 line-clamp-3 text-sm leading-relaxed text-on-surface-variant">
                                {{ $facility->description }}
                            </p>
                            <div class="mt-4 flex flex-wrap items-center gap-x-4 gap-y-1 border-t border-outline-variant/70 pt-3 text-xs text-on-surface-variant">
                                @if ($facility->location)
                                    <span>{{ $facility->location }}</span>
                                @endif
                                @if ($facility->capacity)
                                    <span class="font-mono text-primary">{{ $facility->capacity }}</span>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA BANNER --}}
    <section class="bg-primary py-12 text-white sm:py-16">
        <div class="stb-container flex flex-col items-start justify-between gap-6 lg:flex-row lg:items-center">
            <div class="max-w-2xl">
                <p class="text-xs font-semibold uppercase tracking-wider text-accent">Ekosistem Wirausaha Mahasiswa</p>
                <h2 class="mt-2 font-display text-2xl font-extrabold sm:text-3xl">
                    Dukung Produk &amp; Inovasi Startup Mahasiswa STB
                </h2>
                <p class="mt-2 text-sm text-white/80 sm:text-base">
                    Temukan profil tim pendiri, tahap inkubasi, serta katalog produk unggulan yang dikembangkan di lingkungan Sekolah Tinggi Bisnis.
                </p>
            </div>
            <div class="flex flex-col gap-3 sm:flex-row">
                <a href="{{ route('startups.index') }}" class="stb-btn-accent px-6 py-3">Jelajahi Startup</a>
                <a href="{{ route('products.index') }}" class="stb-btn-ghost-light px-6 py-3">Katalog Produk</a>
            </div>
        </div>
    </section>
</x-app-layout>
