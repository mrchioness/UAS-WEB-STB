<x-admin-layout title="Dashboard">
    {{-- KPI Summary Grid (2 cols on mobile 360px, 4 cols on desktop) --}}
    <div class="grid grid-cols-2 gap-3 sm:gap-5 xl:grid-cols-4">
        <a href="{{ route('admin.news.index') }}" class="stb-card p-4 hover:border-primary hover:shadow-sm sm:p-5">
            <div class="flex items-start justify-between gap-2">
                <p class="text-xs font-semibold text-on-surface-variant sm:text-sm">Berita</p>
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-primary-container text-primary">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5"/></svg>
                </span>
            </div>
            <p class="mt-3 font-mono text-2xl font-semibold text-primary tabular-nums sm:text-3xl">{{ $counts['news'] }}</p>
            <p class="mt-1 text-[11px] font-medium text-on-surface-variant">Artikel publik</p>
        </a>

        <a href="{{ route('admin.announcements.index') }}" class="stb-card p-4 hover:border-primary hover:shadow-sm sm:p-5">
            <div class="flex items-start justify-between gap-2">
                <p class="text-xs font-semibold text-on-surface-variant sm:text-sm">Pengumuman</p>
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-accent-container text-on-accent-container">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.34 15.84c-.688-.06-1.386-.09-2.09-.09H7.5a4.5 4.5 0 1 1 0-9h.75"/></svg>
                </span>
            </div>
            <p class="mt-3 font-mono text-2xl font-semibold text-primary tabular-nums sm:text-3xl">{{ $counts['announcements'] }}</p>
            <p class="mt-1 text-[11px] font-medium text-on-surface-variant">Aktif di portal</p>
        </a>

        <a href="{{ route('admin.startups.index') }}" class="stb-card p-4 hover:border-primary hover:shadow-sm sm:p-5">
            <div class="flex items-start justify-between gap-2">
                <p class="text-xs font-semibold text-on-surface-variant sm:text-sm">Startup</p>
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-primary text-white">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.59 14.37a6 6 0 0 1-5.84 7.38v-4.8m5.84-2.58a14.98 14.98 0 0 0 6.16-12.12"/></svg>
                </span>
            </div>
            <p class="mt-3 font-mono text-2xl font-semibold text-primary tabular-nums sm:text-3xl">{{ $counts['startups'] }}</p>
            <p class="mt-1 text-[11px] font-medium text-success">{{ $counts['commercial_startups'] }} komersial</p>
        </a>

        <a href="{{ route('admin.products.index') }}" class="stb-card p-4 hover:border-primary hover:shadow-sm sm:p-5">
            <div class="flex items-start justify-between gap-2">
                <p class="text-xs font-semibold text-on-surface-variant sm:text-sm">Produk</p>
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-success-container text-on-success-container">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5"/></svg>
                </span>
            </div>
            <p class="mt-3 font-mono text-2xl font-semibold text-primary tabular-nums sm:text-3xl">{{ $counts['products'] }}</p>
            <p class="mt-1 text-[11px] font-medium text-on-surface-variant">Katalog mahasiswa</p>
        </a>
    </div>

    {{-- Secondary Counts --}}
    <div class="mt-4 grid grid-cols-2 gap-3 sm:gap-5 {{ auth()->user()->isAdmin() ? 'xl:grid-cols-3' : 'xl:grid-cols-2' }}">
        <a href="{{ route('admin.programs.index') }}" class="stb-card flex items-center justify-between p-4 hover:border-primary">
            <div>
                <p class="text-xs font-semibold text-on-surface-variant">Program Studi</p>
                <p class="mt-1 font-mono text-xl font-semibold text-primary tabular-nums">{{ $counts['programs'] }}</p>
            </div>
            <span class="text-xs font-semibold text-primary">Kelola &rarr;</span>
        </a>
        <a href="{{ route('admin.facilities.index') }}" class="stb-card flex items-center justify-between p-4 hover:border-primary">
            <div>
                <p class="text-xs font-semibold text-on-surface-variant">Fasilitas Kampus</p>
                <p class="mt-1 font-mono text-xl font-semibold text-primary tabular-nums">{{ $counts['facilities'] }}</p>
            </div>
            <span class="text-xs font-semibold text-primary">Kelola &rarr;</span>
        </a>
        @if (auth()->user()->isAdmin())
            <a href="{{ route('admin.users.index') }}" class="stb-card col-span-2 flex items-center justify-between p-4 hover:border-primary xl:col-span-1">
                <div>
                    <p class="text-xs font-semibold text-on-surface-variant">Pengguna Portal</p>
                    <p class="mt-1 font-mono text-xl font-semibold text-primary tabular-nums">{{ $counts['users'] }}</p>
                </div>
                <span class="text-xs font-semibold text-primary">Kelola &rarr;</span>
            </a>
        @endif
    </div>

    {{-- Recent Data Grid --}}
    <div class="mt-8 grid grid-cols-1 gap-6 xl:grid-cols-12">
        {{-- Startup Terbaru --}}
        <section class="stb-card overflow-hidden xl:col-span-7">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-outline-variant p-5">
                <div>
                    <h2 class="font-display text-lg font-extrabold text-primary">Data Startup Terbaru</h2>
                    <p class="text-xs text-on-surface-variant">Geser tabel untuk melihat aksi lengkap pada layar kecil.</p>
                </div>
                <a href="{{ route('admin.startups.create') }}" class="stb-btn-accent px-4 py-2 text-xs">
                    + Tambah Startup
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[520px] border-collapse text-left text-sm">
                    <thead class="border-b border-outline-variant bg-surface-low text-xs font-semibold text-on-surface-variant">
                        <tr>
                            <th class="px-5 py-3">Startup</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-center">Produk</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @forelse ($recentStartups as $startup)
                            <tr class="hover:bg-surface-low/60">
                                <td class="px-5 py-3.5">
                                    <p class="font-semibold text-primary">{{ $startup->name }}</p>
                                    <p class="text-xs text-on-surface-variant">{{ $startup->category }} · {{ $startup->batch }}</p>
                                </td>
                                <td class="px-4 py-3.5">
                                    <x-status-badge :variant="$startup->status_variant">{{ $startup->status }}</x-status-badge>
                                </td>
                                <td class="px-4 py-3.5 text-center font-mono text-xs font-semibold text-primary tabular-nums">
                                    {{ $startup->products_count }}
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <a href="{{ route('admin.startups.edit', $startup) }}" class="inline-flex rounded-lg border border-outline-variant px-3 py-1.5 text-xs font-semibold text-primary hover:bg-primary-container">
                                        Edit
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-8 text-center text-sm text-on-surface-variant">Belum ada data startup.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{-- Berita Terbaru --}}
        <section class="stb-card overflow-hidden xl:col-span-5">
            <div class="flex items-center justify-between gap-3 border-b border-outline-variant p-5">
                <h2 class="font-display text-lg font-extrabold text-primary">Berita Terbaru</h2>
                <a href="{{ route('admin.news.create') }}" class="stb-btn-primary px-3.5 py-2 text-xs">
                    + Tambah
                </a>
            </div>
            <div class="divide-y divide-outline-variant">
                @forelse ($recentNews as $item)
                    <div class="flex items-start justify-between gap-3 p-4 hover:bg-surface-low/50">
                        <div class="min-w-0">
                            <p class="line-clamp-1 text-sm font-semibold text-on-surface">{{ $item->title }}</p>
                            <p class="mt-0.5 text-xs text-on-surface-variant">{{ $item->category }} · <span class="font-mono">{{ $item->formatted_date }}</span></p>
                        </div>
                        <a href="{{ route('admin.news.edit', $item) }}" class="shrink-0 rounded-lg border border-outline-variant px-2.5 py-1 text-xs font-semibold text-primary hover:bg-primary-container">
                            Edit
                        </a>
                    </div>
                @empty
                    <p class="p-6 text-center text-sm text-on-surface-variant">Belum ada berita.</p>
                @endforelse
            </div>
        </section>
    </div>
</x-admin-layout>
