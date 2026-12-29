<x-admin-layout title="Dashboard">
    {{-- KPI Summary Grid (2 cols on mobile 360px, 4 cols on desktop) --}}
    <div class="grid grid-cols-2 gap-3 sm:gap-5 xl:grid-cols-4">
        <a href="{{ route('admin.news.index') }}" class="stb-card p-4 hover:border-primary hover:shadow-sm sm:p-5">
            <div class="flex items-start justify-between gap-2">
                <p class="text-xs font-semibold text-on-surface-variant sm:text-sm">Berita</p>
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-primary-container text-primary">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 0 1-2.25 2.25M16.5 7.5V18a2.25 2.25 0 0 0 2.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 0 0 2.25 2.25h13.5M6 7.5h3v3H6v-3Z"/></svg>
                </span>
            </div>
            <p class="mt-3 font-mono text-2xl font-semibold text-primary tabular-nums sm:text-3xl">{{ $counts['news'] }}</p>
            <p class="mt-1 text-[11px] font-medium text-on-surface-variant">Artikel publik</p>
        </a>

        <a href="{{ route('admin.announcements.index') }}" class="stb-card p-4 hover:border-primary hover:shadow-sm sm:p-5">
            <div class="flex items-start justify-between gap-2">
                <p class="text-xs font-semibold text-on-surface-variant sm:text-sm">Pengumuman</p>
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-accent-container text-on-accent-container">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.34 15.84c-.688-.06-1.386-.09-2.09-.09H7.5a4.5 4.5 0 1 1 0-9h.75c.704 0 1.402-.03 2.09-.09m0 9.18c.253.962.584 1.892.985 2.783.247.55.06 1.21-.463 1.511l-.657.38c-.551.318-1.26.117-1.527-.461a20.845 20.845 0 0 1-1.44-4.282m3.102.069a18.03 18.03 0 0 1-.59-4.59c0-1.586.205-3.124.59-4.59m0 9.18a23.848 23.848 0 0 1 8.835 2.535M10.34 6.66a23.847 23.847 0 0 0 8.835-2.535m0 0A23.74 23.74 0 0 0 18.795 3m.38 1.125a23.91 23.91 0 0 1 1.014 5.395m-1.014 8.855c-.118.38-.245.754-.38 1.125m.38-1.125a23.91 23.91 0 0 0 1.014-5.395m0-3.46c.495.413.811 1.035.811 1.73 0 .695-.316 1.317-.811 1.73m0-3.46a24.347 24.347 0 0 1 0 3.46"/></svg>
                </span>
            </div>
            <p class="mt-3 font-mono text-2xl font-semibold text-primary tabular-nums sm:text-3xl">{{ $counts['announcements'] }}</p>
            <p class="mt-1 text-[11px] font-medium text-on-surface-variant">Aktif di portal</p>
        </a>

        <a href="{{ route('admin.startups.index') }}" class="stb-card p-4 hover:border-primary hover:shadow-sm sm:p-5">
            <div class="flex items-start justify-between gap-2">
                <p class="text-xs font-semibold text-on-surface-variant sm:text-sm">Startup</p>
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-primary text-white">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.59 14.37a6 6 0 0 1-5.84 7.38v-4.8m5.84-2.58a14.98 14.98 0 0 0 6.16-12.12A14.98 14.98 0 0 0 9.631 8.41m5.96 5.96a14.926 14.926 0 0 1-5.841 2.58m-.119-8.54a6 6 0 0 0-7.381 5.84h4.8m2.581-5.84a14.927 14.927 0 0 0-2.58 5.84m2.699 2.7c-.103.021-.207.041-.311.06a15.09 15.09 0 0 1-2.448-2.448 14.9 14.9 0 0 1 .06-.312m-2.24 2.39a4.493 4.493 0 0 0-1.757 4.306 4.493 4.493 0 0 0 4.306-1.758M16.5 9a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0Z"/></svg>
                </span>
            </div>
            <p class="mt-3 font-mono text-2xl font-semibold text-primary tabular-nums sm:text-3xl">{{ $counts['startups'] }}</p>
            <p class="mt-1 text-[11px] font-medium text-success">{{ $counts['commercial_startups'] }} komersial</p>
        </a>

        <a href="{{ route('admin.products.index') }}" class="stb-card p-4 hover:border-primary hover:shadow-sm sm:p-5">
            <div class="flex items-start justify-between gap-2">
                <p class="text-xs font-semibold text-on-surface-variant sm:text-sm">Produk</p>
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-success-container text-on-success-container">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z"/></svg>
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
