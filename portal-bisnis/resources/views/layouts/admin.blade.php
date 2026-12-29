<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ isset($title) ? $title.' — STB Admin' : 'Dashboard Admin — STB Portal' }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-surface-low text-on-surface" x-data="{ sidebarOpen: false }" @keydown.escape.window="sidebarOpen = false">
    <div class="flex min-h-screen">
        {{-- Mobile Backdrop --}}
        <div
            x-show="sidebarOpen"
            x-cloak
            x-transition.opacity
            @click="sidebarOpen = false"
            class="fixed inset-0 z-40 bg-primary/50 backdrop-blur-xs lg:hidden"
        ></div>

        {{-- Sidebar (Desktop Fixed / Mobile Drawer) --}}
        <aside
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
            class="fixed inset-y-0 left-0 z-50 flex w-64 shrink-0 flex-col border-r-[3px] border-accent bg-primary text-white transition-transform duration-200 lg:static lg:z-auto"
        >
            <div class="flex h-16 items-center justify-between border-b border-white/10 px-5">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-accent font-display text-lg font-extrabold text-primary">
                        S
                    </span>
                    <div class="leading-tight">
                        <span class="block font-display text-base font-extrabold text-white">STB Admin</span>
                        <span class="block text-[11px] text-white/70">Panel Pengelola</span>
                    </div>
                </a>
                <button
                    type="button"
                    @click="sidebarOpen = false"
                    class="rounded-lg p-1.5 text-white/75 hover:bg-white/10 hover:text-white lg:hidden"
                    aria-label="Tutup menu"
                >
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <nav aria-label="Menu admin" class="flex-1 space-y-1 overflow-y-auto px-3 py-4 text-sm">
                <a
                    href="{{ route('admin.dashboard') }}"
                    class="flex items-center gap-3 rounded-lg px-3 py-2.5 font-semibold transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-accent text-primary' : 'text-white/85 hover:bg-white/10 hover:text-white' }}"
                >
                    <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5 12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1v-9.5Z"/></svg>
                    <span>Dashboard</span>
                </a>

                <p class="px-3 pb-1 pt-4 text-[10px] font-bold uppercase tracking-wider text-accent/90">Inkubator &amp; Produk</p>

                <a
                    href="{{ route('admin.startups.index') }}"
                    class="flex items-center gap-3 rounded-lg px-3 py-2.5 font-semibold transition-colors {{ request()->routeIs('admin.startups.*') ? 'bg-accent text-primary' : 'text-white/85 hover:bg-white/10 hover:text-white' }}"
                >
                    <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.59 14.37a6 6 0 0 1-5.84 7.38v-4.8m5.84-2.58a14.98 14.98 0 0 0 6.16-12.12A14.98 14.98 0 0 0 9.631 8.41"/></svg>
                    <span>Startup Mahasiswa</span>
                </a>

                <a
                    href="{{ route('admin.products.index') }}"
                    class="flex items-center gap-3 rounded-lg px-3 py-2.5 font-semibold transition-colors {{ request()->routeIs('admin.products.*') ? 'bg-accent text-primary' : 'text-white/85 hover:bg-white/10 hover:text-white' }}"
                >
                    <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25"/></svg>
                    <span>Produk Mahasiswa</span>
                </a>

                <p class="px-3 pb-1 pt-4 text-[10px] font-bold uppercase tracking-wider text-accent/90">Konten Portal</p>

                <a
                    href="{{ route('admin.news.index') }}"
                    class="flex items-center gap-3 rounded-lg px-3 py-2.5 font-semibold transition-colors {{ request()->routeIs('admin.news.*') ? 'bg-accent text-primary' : 'text-white/85 hover:bg-white/10 hover:text-white' }}"
                >
                    <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 0 1-2.25 2.25M16.5 7.5V18"/></svg>
                    <span>Berita</span>
                </a>

                <a
                    href="{{ route('admin.announcements.index') }}"
                    class="flex items-center gap-3 rounded-lg px-3 py-2.5 font-semibold transition-colors {{ request()->routeIs('admin.announcements.*') ? 'bg-accent text-primary' : 'text-white/85 hover:bg-white/10 hover:text-white' }}"
                >
                    <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.34 15.84c-.688-.06-1.386-.09-2.09-.09H7.5a4.5 4.5 0 1 1 0-9h.75c.704 0 1.402-.03 2.09-.09m0 9.18c.253.962.584 1.892.985 2.783"/></svg>
                    <span>Pengumuman</span>
                </a>

                <a
                    href="{{ route('admin.programs.index') }}"
                    class="flex items-center gap-3 rounded-lg px-3 py-2.5 font-semibold transition-colors {{ request()->routeIs('admin.programs.*') ? 'bg-accent text-primary' : 'text-white/85 hover:bg-white/10 hover:text-white' }}"
                >
                    <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347"/></svg>
                    <span>Program Studi</span>
                </a>

                <a
                    href="{{ route('admin.facilities.index') }}"
                    class="flex items-center gap-3 rounded-lg px-3 py-2.5 font-semibold transition-colors {{ request()->routeIs('admin.facilities.*') ? 'bg-accent text-primary' : 'text-white/85 hover:bg-white/10 hover:text-white' }}"
                >
                    <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5"/></svg>
                    <span>Fasilitas</span>
                </a>

                @if (auth()->user()?->isAdmin())
                    <p class="px-3 pb-1 pt-4 text-[10px] font-bold uppercase tracking-wider text-accent/90">Pengaturan Akses</p>

                    <a
                        href="{{ route('admin.users.index') }}"
                        class="flex items-center gap-3 rounded-lg px-3 py-2.5 font-semibold transition-colors {{ request()->routeIs('admin.users.*') ? 'bg-accent text-primary' : 'text-white/85 hover:bg-white/10 hover:text-white' }}"
                    >
                        <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Z"/></svg>
                        <span>Manajemen Pengguna</span>
                    </a>
                @endif
            </nav>

            <div class="border-t border-white/10 p-3">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-xs font-semibold text-white/80 transition-colors hover:bg-white/10 hover:text-white">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    <span>Lihat Portal Publik</span>
                </a>
            </div>
        </aside>

        {{-- Main Content Area --}}
        <div class="flex min-w-0 flex-1 flex-col">
            {{-- Topbar --}}
            <header class="sticky top-0 z-30 flex h-16 items-center justify-between gap-3 border-b border-outline-variant bg-white px-4 sm:px-6">
                <div class="flex min-w-0 items-center gap-3">
                    <button
                        type="button"
                        @click="sidebarOpen = true"
                        aria-label="Buka menu admin"
                        class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border border-outline-variant text-primary hover:bg-primary-container lg:hidden"
                    >
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    <h1 class="truncate font-display text-lg font-extrabold text-primary sm:text-xl">
                        {{ $title ?? 'Dashboard' }}
                    </h1>
                </div>

                <div class="flex shrink-0 items-center gap-3">
                    <div class="hidden text-right sm:block">
                        <p class="text-xs font-bold text-primary">{{ auth()->user()?->name }}</p>
                        <p class="text-[11px] font-medium text-on-surface-variant">{{ auth()->user()?->role_label }}</p>
                    </div>
                    <x-status-badge :variant="auth()->user()?->isAdmin() ? 'solid-accent' : 'info'">
                        {{ auth()->user()?->role_label }}
                    </x-status-badge>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rounded-lg border border-outline-variant px-3 py-1.5 text-xs font-semibold text-primary transition-colors hover:border-error hover:bg-error-container/50 hover:text-error">
                            Keluar
                        </button>
                    </form>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 lg:p-8">
                @if (session('status'))
                    <div
                        x-data="{ show: true }"
                        x-show="show"
                        class="mb-5 flex items-center justify-between gap-3 rounded-xl border border-success/20 bg-success-container px-4 py-3 text-sm font-medium text-on-success-container"
                        role="status"
                    >
                        <span>{{ session('status') }}</span>
                        <button type="button" @click="show = false" class="rounded p-1 hover:bg-success/10" aria-label="Tutup">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                @endif

                @if ($errors->has('delete'))
                    <div class="mb-5 rounded-xl border border-error/20 bg-error-container px-4 py-3 text-sm font-medium text-on-error-container">
                        {{ $errors->first('delete') }}
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>
