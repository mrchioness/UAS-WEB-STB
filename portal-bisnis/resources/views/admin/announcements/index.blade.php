<x-admin-layout title="Data Pengumuman">
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <p class="text-sm text-on-surface-variant">Kelola pengumuman akademik, jadwal kegiatan, dan seleksi Inkubator Bisnis.</p>
        <a href="{{ route('admin.announcements.create') }}" class="stb-btn-accent shrink-0 self-start sm:self-auto">+ Tambah Pengumuman</a>
    </div>

    <form method="GET" action="{{ route('admin.announcements.index') }}" class="mb-6 flex flex-col gap-3 rounded-2xl border border-outline-variant bg-white p-4 sm:flex-row">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari judul atau kategori pengumuman..." class="flex-1 rounded-lg border border-outline-variant px-3.5 py-2 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15">
        <button type="submit" class="stb-btn-primary">Cari</button>
        @if (request('q')) <a href="{{ route('admin.announcements.index') }}" class="stb-btn-outline">Reset</a> @endif
    </form>

    <div class="stb-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[680px] border-collapse text-left text-sm">
                <thead class="border-b border-outline-variant bg-surface-low text-xs font-semibold text-on-surface-variant">
                    <tr>
                        <th class="px-5 py-3.5">Pengumuman</th>
                        <th class="px-4 py-3.5">Prioritas</th>
                        <th class="px-4 py-3.5">Tanggal</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($announcements as $item)
                        <tr class="hover:bg-surface-low/60">
                            <td class="px-5 py-3.5">
                                <p class="font-semibold text-primary">{{ Str::limit($item->title, 58) }}</p>
                                <p class="text-xs text-on-surface-variant">{{ $item->category }}</p>
                            </td>
                            <td class="px-4 py-3.5">
                                @if ($item->is_important)
                                    <x-status-badge variant="danger">Penting</x-status-badge>
                                @else
                                    <x-status-badge variant="info">Normal</x-status-badge>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 font-mono text-xs text-on-surface-variant tabular-nums">{{ $item->formatted_date }}</td>
                            <td class="px-5 py-3.5 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('announcements.show', $item) }}" target="_blank" class="rounded-lg border border-outline-variant px-2.5 py-1.5 text-xs font-semibold text-on-surface-variant hover:border-primary hover:text-primary">Lihat</a>
                                    <a href="{{ route('admin.announcements.edit', $item) }}" class="rounded-lg border border-outline-variant px-2.5 py-1.5 text-xs font-semibold text-primary hover:bg-primary-container">Edit</a>
                                    <form method="POST" action="{{ route('admin.announcements.destroy', $item) }}" onsubmit="return confirm('Hapus pengumuman ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-lg border border-outline-variant px-2.5 py-1.5 text-xs font-semibold text-error hover:bg-error-container">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-5 py-10 text-center text-sm text-on-surface-variant">Belum ada pengumuman.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $announcements->links() }}
</x-admin-layout>
