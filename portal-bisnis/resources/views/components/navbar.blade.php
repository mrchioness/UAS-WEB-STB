@php
    $isAboutActive = request()->routeIs('profile', 'programs.*', 'facilities.*');
    $isInfoActive = request()->routeIs('news.*', 'announcements.*');
    $isIncubatorActive = request()->routeIs('startups.*', 'products.*');
@endphp

<header
    x-data="{ mobileOpen: false, tentangOpen: false, infoOpen: false, userOpen: false }"
    @keydown.escape.window="mobileOpen = false; tentangOpen = false; infoOpen = false; userOpen = false"
    class="sticky top-0 z-50 border-b-[3px] border-accent bg-primary text-white shadow-sm"
>
    <div class="stb-container flex h-16 items-center justify-between gap-3 sm:h-[72px]">
        {{-- Brand Logo --}}
        <a href="{{ route('home') }}" class="flex min-w-0 items-center gap-3 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent">
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-accent font-display text-xl font-extrabold text-primary shadow-xs">
                S
            </span>
            <span class="min-w-0 leading-tight">
                <span class="block truncate font-display text-base font-extrabold tracking-tight text-white sm:text-lg">
                    STB Portal
                </span>
                <span class="block truncate text-[11px] font-medium text-white/75 sm:text-xs">
                    Inkubator &amp; Produk
                </span>
            </span>
        </a>

        {{-- Desktop Navigation --}}
        <nav aria-label="Navigasi utama" class="hidden items-center gap-1 lg:flex">
            <a
                href="{{ route('home') }}"
                class="rounded-lg px-3.5 py-2 text-sm font-semibold transition-colors duration-150 {{ request()->routeIs('home') ? 'text-accent' : 'text-white/90 hover:bg-white/10 hover:text-white' }}"
            >
                Beranda
            </a>

            {{-- Dropdown: Profil & Akademik --}}
            <div class="relative" @click.outside="tentangOpen = false">
                <button
                    type="button"
                    @click="tentangOpen = !tentangOpen; infoOpen = false"
                    :aria-expanded="tentangOpen.toString()"
                    class="inline-flex items-center gap-1.5 rounded-lg px-3.5 py-2 text-sm font-semibold transition-colors duration-150 {{ $isAboutActive ? 'text-accent' : 'text-white/90 hover:bg-white/10 hover:text-white' }}"
                >
                    <span>Tentang STB</span>
                    <svg class="h-4 w-4 transition-transform duration-150" :class="tentangOpen && 'rotate-180'" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/>
                    </svg>
                </button>
                <div
                    x-show="tentangOpen"
                    x-cloak
                    x-transition:enter="transition ease-out duration-150"
                    x-transition:enter-start="opacity-0 -translate-y-1"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    x-transition:leave="transition ease-in duration-100"
                    x-transition:leave-start="opacity-100 translate-y-0"
                    x-transition:leave-end="opacity-0 -translate-y-1"
                    class="absolute left-0 mt-2 w-56 overflow-hidden rounded-xl border border-outline-variant bg-white py-1.5 text-on-surface shadow-lg"
                >
                    <a href="{{ route('profile') }}" class="flex flex-col px-4 py-2.5 text-sm transition-colors hover:bg-primary-container {{ request()->routeIs('profile') ? 'bg-primary-container/60 font-semibold text-primary' : '' }}">
                        <span class="font-semibold text-primary">Profil Institusi</span>
                        <span class="text-xs text-on-surface-variant">Sejarah, visi, &amp; misi</span>
                    </a>
                    <a href="{{ route('programs.index') }}" class="flex flex-col px-4 py-2.5 text-sm transition-colors hover:bg-primary-container {{ request()->routeIs('programs.*') ? 'bg-primary-container/60 font-semibold text-primary' : '' }}">
                        <span class="font-semibold text-primary">Program Studi</span>
                        <span class="text-xs text-on-surface-variant">Kurikulum bisnis &amp; inovasi</span>
                    </a>
                    <a href="{{ route('facilities.index') }}" class="flex flex-col px-4 py-2.5 text-sm transition-colors hover:bg-primary-container {{ request()->routeIs('facilities.*') ? 'bg-primary-container/60 font-semibold text-primary' : '' }}">
                        <span class="font-semibold text-primary">Fasilitas Kampus</span>
                        <span class="text-xs text-on-surface-variant">Coworking, lab, &amp; auditorium</span>
                    </a>
                </div>
            </div>

            {{-- Dropdown: Informasi Kampus --}}
            <div class="relative" @click.outside="infoOpen = false">
                <button
                    type="button"
                    @click="infoOpen = !infoOpen; tentangOpen = false"
                    :aria-expanded="infoOpen.toString()"
                    class="inline-flex items-center gap-1.5 rounded-lg px-3.5 py-2 text-sm font-semibold transition-colors duration-150 {{ $isInfoActive ? 'text-accent' : 'text-white/90 hover:bg-white/10 hover:text-white' }}"
                >
                    <span>Informasi</span>
                    <svg class="h-4 w-4 transition-transform duration-150" :class="infoOpen && 'rotate-180'" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/>
                    </svg>
                </button>
                <div
                    x-show="infoOpen"
                    x-cloak
                    x-transition:enter="transition ease-out duration-150"
                    x-transition:enter-start="opacity-0 -translate-y-1"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    x-transition:leave="transition ease-in duration-100"
                    x-transition:leave-start="opacity-100 translate-y-0"
                    x-transition:leave-end="opacity-0 -translate-y-1"
                    class="absolute left-0 mt-2 w-56 overflow-hidden rounded-xl border border-outline-variant bg-white py-1.5 text-on-surface shadow-lg"
                >
                    <a href="{{ route('news.index') }}" class="flex flex-col px-4 py-2.5 text-sm transition-colors hover:bg-primary-container {{ request()->routeIs('news.*') ? 'bg-primary-container/60 font-semibold text-primary' : '' }}">
                        <span class="font-semibold text-primary">Berita Terbaru</span>
                        <span class="text-xs text-on-surface-variant">Liputan kegiatan &amp; prestasi</span>
                    </a>
                    <a href="{{ route('announcements.index') }}" class="flex flex-col px-4 py-2.5 text-sm transition-colors hover:bg-primary-container {{ request()->routeIs('announcements.*') ? 'bg-primary-container/60 font-semibold text-primary' : '' }}">
                        <span class="font-semibold text-primary">Pengumuman</span>
                        <span class="text-xs text-on-surface-variant">Info akademik &amp; inkubator</span>
                    </a>
                </div>
            </div>

            <a
                href="{{ route('startups.index') }}"
                class="rounded-lg px-3.5 py-2 text-sm font-semibold transition-colors duration-150 {{ request()->routeIs('startups.*') ? 'text-accent' : 'text-white/90 hover:bg-white/10 hover:text-white' }}"
            >
                Startup Mahasiswa
            </a>

            <a
                href="{{ route('products.index') }}"
                class="rounded-lg px-3.5 py-2 text-sm font-semibold transition-colors duration-150 {{ request()->routeIs('products.*') ? 'text-accent' : 'text-white/90 hover:bg-white/10 hover:text-white' }}"
            >
                Katalog Produk
            </a>
        </nav>

        {{-- Right Actions --}}
        <div class="flex shrink-0 items-center gap-2">
            @auth
                <div class="relative" @click.outside="userOpen = false">
                    <button
                        type="button"
                        @click="userOpen = !userOpen"
                        class="inline-flex items-center gap-2 rounded-lg bg-accent px-3.5 py-2 text-xs font-bold text-primary transition-colors hover:bg-accent-hover sm:px-4 sm:text-sm"
                    >
                        <span class="max-w-[100px] truncate">{{ Auth::user()->name }}</span>
                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/>
                        </svg>
                    </button>
                    <div
                        x-show="userOpen"
                        x-cloak
                        class="absolute right-0 mt-2 w-48 overflow-hidden rounded-xl border border-outline-variant bg-white py-1.5 text-on-surface shadow-lg"
                    >
                        <div class="border-b border-outline-variant px-4 py-2">
                            <p class="truncate text-xs font-semibold text-primary">{{ Auth::user()->name }}</p>
                            <p class="truncate text-[11px] text-on-surface-variant">{{ Auth::user()->email }}</p>
                        </div>
                        <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-sm font-semibold text-primary transition-colors hover:bg-primary-container">
                            Dashboard Admin
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full px-4 py-2 text-left text-sm font-medium text-error transition-colors hover:bg-error-container/50">
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <a
                    href="{{ route('login') }}"
                    class="inline-flex items-center justify-center rounded-lg bg-accent px-3.5 py-2 text-xs font-bold text-primary transition-colors duration-150 hover:bg-accent-hover sm:px-4 sm:text-sm"
                >
                    Login
                </a>
            @endauth

            {{-- Mobile Menu Toggle --}}
            <button
                type="button"
                @click="mobileOpen = !mobileOpen"
                :aria-expanded="mobileOpen.toString()"
                aria-label="Buka menu navigasi"
                class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-white/20 bg-white/10 text-white transition-colors hover:bg-white/20 lg:hidden"
            >
                <svg x-show="!mobileOpen" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
                <svg x-show="mobileOpen" x-cloak class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>

    {{-- Mobile Navigation Drawer --}}
    <div
        x-show="mobileOpen"
        x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-2"
        class="border-t border-white/10 bg-secondary lg:hidden"
    >
        <nav aria-label="Navigasi mobile" class="stb-container flex flex-col gap-1 py-4">
            <a href="{{ route('home') }}" class="rounded-lg px-3.5 py-2.5 text-sm font-semibold {{ request()->routeIs('home') ? 'bg-white/15 text-accent' : 'text-white hover:bg-white/10' }}">
                Beranda
            </a>
            <a href="{{ route('profile') }}" class="rounded-lg px-3.5 py-2.5 text-sm font-semibold {{ request()->routeIs('profile') ? 'bg-white/15 text-accent' : 'text-white hover:bg-white/10' }}">
                Profil Institusi
            </a>
            <a href="{{ route('programs.index') }}" class="rounded-lg px-3.5 py-2.5 text-sm font-semibold {{ request()->routeIs('programs.*') ? 'bg-white/15 text-accent' : 'text-white hover:bg-white/10' }}">
                Program Studi
            </a>
            <a href="{{ route('facilities.index') }}" class="rounded-lg px-3.5 py-2.5 text-sm font-semibold {{ request()->routeIs('facilities.*') ? 'bg-white/15 text-accent' : 'text-white hover:bg-white/10' }}">
                Fasilitas Kampus
            </a>
            <a href="{{ route('news.index') }}" class="rounded-lg px-3.5 py-2.5 text-sm font-semibold {{ request()->routeIs('news.*') ? 'bg-white/15 text-accent' : 'text-white hover:bg-white/10' }}">
                Berita Terbaru
            </a>
            <a href="{{ route('announcements.index') }}" class="rounded-lg px-3.5 py-2.5 text-sm font-semibold {{ request()->routeIs('announcements.*') ? 'bg-white/15 text-accent' : 'text-white hover:bg-white/10' }}">
                Pengumuman
            </a>
            <div class="my-1.5 border-t border-white/15"></div>
            <p class="px-3.5 pb-1 text-[11px] font-semibold uppercase tracking-wider text-accent">
                Inkubator Bisnis STB
            </p>
            <a href="{{ route('startups.index') }}" class="rounded-lg px-3.5 py-2.5 text-sm font-semibold {{ request()->routeIs('startups.*') ? 'bg-accent text-primary' : 'bg-white/10 text-white hover:bg-white/20' }}">
                Startup Mahasiswa
            </a>
            <a href="{{ route('products.index') }}" class="rounded-lg px-3.5 py-2.5 text-sm font-semibold {{ request()->routeIs('products.*') ? 'bg-accent text-primary' : 'bg-white/10 text-white hover:bg-white/20' }}">
                Katalog Produk Mahasiswa
            </a>
        </nav>
    </div>
</header>
