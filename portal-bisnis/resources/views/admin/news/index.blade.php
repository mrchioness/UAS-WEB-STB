<x-admin-layout title="Data Berita">
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <p class="text-sm text-on-surface-variant">Kelola artikel berita kampus, liputan kegiatan, dan prestasi mahasiswa.</p>
        <a href="{{ route('admin.news.create') }}" class="stb-btn-accent shrink-0 self-start sm:self-auto">+ Tambah Berita</a>
    </div>

    <form method="GET" action="{{ route('admin.news.index') }}" class="mb-6 flex flex-col gap-3 rounded-2xl border border-outline-variant bg-white p-4 sm:flex-row">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari judul, kategori, atau penulis..." class="flex-1 rounded-lg border border-outline-variant px-3.5 py-2 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15">
        <button type="submit" class="stb-btn-primary">Cari</button>
        @if (request('q')) <a href="{{ route('admin.news.index') }}" class="stb-btn-outline">Reset</a> @endif
    </form>

    <div class="stb-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[680px] border-collapse text-left text-sm">
                <thead class="border-b border-outline-variant bg-surface-low text-xs font-semibold text-on-surface-variant">
                    <tr>
                        <th class="px-5 py-3.5">Judul Berita</th>
                        <th class="px-4 py-3.5">Kategori</th>
                        <th class="px-4 py-3.5">Tanggal</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($newsList as $item)
                        <tr class="hover:bg-surface-low/60">
                            <td class="px-5 py-3.5">
                                <p class="font-semibold text-primary">{{ Str::limit($item->title, 58) }}</p>
                                <p class="text-xs text-on-surface-variant">{{ $item->author_name }}</p>
                            </td>
                            <td class="px-4 py-3.5"><x-status-badge variant="warning">{{ $item->category }}</x-status-badge></td>
                            <td class="px-4 py-3.5 font-mono text-xs text-on-surface-variant tabular-nums">{{ $item->formatted_date }}</td>
                            <td class="px-5 py-3.5 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('news.show', $item) }}" target="_blank" class="rounded-lg border border-outline-variant px-2.5 py-1.5 text-xs font-semibold text-on-surface-variant hover:border-primary hover:text-primary">Lihat</a>
                                    <a href="{{ route('admin.news.edit', $item) }}" class="rounded-lg border border-outline-variant px-2.5 py-1.5 text-xs font-semibold text-primary hover:bg-primary-container">Edit</a>
                                    <form method="POST" action="{{ route('admin.news.destroy', $item) }}" onsubmit="return confirm('Hapus berita ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-lg border border-outline-variant px-2.5 py-1.5 text-xs font-semibold text-error hover:bg-error-container">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-5 py-10 text-center text-sm text-on-surface-variant">Belum ada data berita.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $newsList->links() }}
</x-admin-layout>
