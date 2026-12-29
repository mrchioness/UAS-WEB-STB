<x-admin-layout title="Data Program Studi">
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <p class="text-sm text-on-surface-variant">Kelola program studi Sekolah Tinggi Bisnis beserta akreditasi dan prospek karier.</p>
        <a href="{{ route('admin.programs.create') }}" class="stb-btn-accent shrink-0 self-start sm:self-auto">+ Tambah Prodi</a>
    </div>

    <div class="stb-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[660px] border-collapse text-left text-sm">
                <thead class="border-b border-outline-variant bg-surface-low text-xs font-semibold text-on-surface-variant">
                    <tr>
                        <th class="px-5 py-3.5">Program Studi</th>
                        <th class="px-4 py-3.5">Jenjang</th>
                        <th class="px-4 py-3.5">Akreditasi</th>
                        <th class="px-4 py-3.5 text-center">Urutan</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($studyPrograms as $item)
                        <tr class="hover:bg-surface-low/60">
                            <td class="px-5 py-3.5">
                                <p class="font-semibold text-primary">{{ $item->name }}</p>
                                <p class="text-xs text-on-surface-variant">{{ $item->duration }}</p>
                            </td>
                            <td class="px-4 py-3.5 font-mono text-xs font-semibold text-primary">{{ $item->degree }}</td>
                            <td class="px-4 py-3.5"><x-status-badge variant="success">{{ $item->accreditation }}</x-status-badge></td>
                            <td class="px-4 py-3.5 text-center font-mono text-xs tabular-nums">{{ $item->sort_order }}</td>
                            <td class="px-5 py-3.5 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.programs.edit', $item) }}" class="rounded-lg border border-outline-variant px-2.5 py-1.5 text-xs font-semibold text-primary hover:bg-primary-container">Edit</a>
                                    <form method="POST" action="{{ route('admin.programs.destroy', $item) }}" onsubmit="return confirm('Hapus program studi ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-lg border border-outline-variant px-2.5 py-1.5 text-xs font-semibold text-error hover:bg-error-container">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-10 text-center text-sm text-on-surface-variant">Belum ada program studi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $studyPrograms->links() }}
</x-admin-layout>
