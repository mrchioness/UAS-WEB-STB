<footer class="border-t-4 border-accent bg-primary text-white">
    <div class="stb-container py-12 lg:py-16">
        <div class="grid grid-cols-1 gap-10 md:grid-cols-2 lg:grid-cols-4">
            {{-- Identitas Institusi --}}
            <div class="space-y-4 lg:col-span-1">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-accent font-display text-xl font-extrabold text-primary">
                        S
                    </span>
                    <div class="leading-tight">
                        <span class="block font-display text-lg font-extrabold text-white">STB Portal</span>
                        <span class="block text-xs text-white/75">Sekolah Tinggi Bisnis</span>
                    </div>
                </a>
                <p class="text-sm leading-relaxed text-white/80">
                    Portal resmi informasi akademik, berita kampus, serta ekosistem Inkubator Bisnis dan Produk Mahasiswa Sekolah Tinggi Bisnis.
                </p>
            </div>

            {{-- Navigasi Portal --}}
            <div>
                <h3 class="mb-4 font-display text-sm font-bold uppercase tracking-wider text-accent">
                    Tentang Institusi
                </h3>
                <ul class="space-y-2.5 text-sm text-white/80">
                    <li><a href="{{ route('profile') }}" class="transition-colors hover:text-accent">Profil &amp; Sejarah STB</a></li>
                    <li><a href="{{ route('programs.index') }}" class="transition-colors hover:text-accent">Program Studi</a></li>
                    <li><a href="{{ route('facilities.index') }}" class="transition-colors hover:text-accent">Fasilitas Kampus</a></li>
                    <li><a href="{{ route('news.index') }}" class="transition-colors hover:text-accent">Berita Terbaru</a></li>
                    <li><a href="{{ route('announcements.index') }}" class="transition-colors hover:text-accent">Pengumuman</a></li>
                </ul>
            </div>

            {{-- Inkubator Bisnis --}}
            <div>
                <h3 class="mb-4 font-display text-sm font-bold uppercase tracking-wider text-accent">
                    Inkubator &amp; Produk
                </h3>
                <ul class="space-y-2.5 text-sm text-white/80">
                    <li><a href="{{ route('startups.index') }}" class="transition-colors hover:text-accent">Direktori Startup Mahasiswa</a></li>
                    <li><a href="{{ route('products.index') }}" class="transition-colors hover:text-accent">Katalog Produk Mahasiswa</a></li>
                    <li><a href="{{ route('startups.index', ['status' => 'Komersial']) }}" class="transition-colors hover:text-accent">Startup Tahap Komersial</a></li>
                    <li><a href="{{ route('startups.index', ['status' => 'Tahap MVP']) }}" class="transition-colors hover:text-accent">Startup Tahap MVP</a></li>
                    <li><a href="{{ route('login') }}" class="transition-colors hover:text-accent">Akses Login Portal</a></li>
                </ul>
            </div>

            {{-- Kontak Resmi --}}
            <div>
                <h3 class="mb-4 font-display text-sm font-bold uppercase tracking-wider text-accent">
                    Kontak Kampus
                </h3>
                <ul class="space-y-3 text-sm text-white/80">
                    <li class="flex items-start gap-2.5">
                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-accent" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-6-5.373-6-10a6 6 0 1 1 12 0c0 4.627-6 10-6 10Z"/>
                            <circle cx="12" cy="11" r="2"/>
                        </svg>
                        <span>Jl. Inovasi Bisnis No. 18, Kampus Terpadu Sekolah Tinggi Bisnis</span>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <svg class="h-4 w-4 shrink-0 text-accent" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l9 6 9-6M5 19h14a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2Z"/>
                        </svg>
                        <span class="font-mono text-xs sm:text-sm">info@stb-portal.ac.id</span>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <svg class="h-4 w-4 shrink-0 text-accent" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.79 19.79 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92Z"/>
                        </svg>
                        <span class="font-mono text-xs sm:text-sm">(022) 8420-1920</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <div class="border-t border-white/10 bg-[#0B203B]">
        <div class="stb-container flex flex-col items-center justify-between gap-2 py-4 text-center text-xs text-white/70 sm:flex-row sm:text-left">
            <p>&copy; {{ date('Y') }} Sekolah Tinggi Bisnis (STB) — Business &amp; Innovation Portal.</p>
            <p>Modul Inkubator Bisnis Mahasiswa &amp; Produk</p>
        </div>
    </div>
</footer>
