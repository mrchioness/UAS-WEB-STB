<x-admin-layout title="Data Startup Mahasiswa">
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-sm text-on-surface-variant">Kelola startup binaan Inkubator Bisnis STB beserta logo, foto, dan status pengembangan.</p>
        </div>
        <a href="{{ route('admin.startups.create') }}" class="stb-btn-accent shrink-0 self-start sm:self-auto">
            + Tambah Startup
        </a>
    </div>

    <form method="GET" action="{{ route('admin.startups.index') }}" class="mb-6 flex flex-col gap-3 rounded-2xl border border-outline-variant bg-white p-4 sm:flex-row">
        <input
            type="search"
            name="q"
            value="{{ request('q') }}"
            placeholder="Cari nama startup, tim, atau kategori..."
            class="flex-1 rounded-lg border border-outline-variant px-3.5 py-2 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15"
        >
        <select name="status" class="rounded-lg border border-outline-variant px-3.5 py-2 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15 sm:w-48">
            <option value="">Semua Status</option>
            @foreach ($statuses as $statusOption)
                <option value="{{ $statusOption }}" @selected(request('status') === $statusOption)>{{ $statusOption }}</option>
            @endforeach
        </select>
        <button type="submit" class="stb-btn-primary">Filter</button>
        @if (request()->hasAny(['q', 'status']))
            <a href="{{ route('admin.startups.index') }}" class="stb-btn-outline">Reset</a>
        @endif
    </form>

    <div class="stb-card overflow-hidden">
        <div class="border-b border-outline-variant px-5 py-3 text-xs text-on-surface-variant sm:hidden">
            Geser tabel ke samping untuk melihat aksi lengkap.
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[700px] border-collapse text-left text-sm">
                <thead class="border-b border-outline-variant bg-surface-low text-xs font-semibold text-on-surface-variant">
                    <tr>
                        <th class="px-5 py-3.5">Startup</th>
                        <th class="px-4 py-3.5">Pendiri / Tim</th>
                        <th class="px-4 py-3.5">Status</th>
                        <th class="px-4 py-3.5 text-center">Produk</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($startups as $startup)
                        <tr class="hover:bg-surface-low/60">
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center overflow-hidden rounded-lg bg-primary font-display text-xs font-extrabold text-white">
                                        @if ($startup->logo_url)
                                            <img src="{{ $startup->logo_url }}" alt="{{ $startup->name }}" class="h-full w-full object-cover">
                                        @else
                                            {{ $startup->code }}
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <p class="truncate font-semibold text-primary">{{ $startup->name }}</p>
                                        <p class="truncate text-xs text-on-surface-variant">{{ $startup->category }} · {{ $startup->batch }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3.5 text-xs text-on-surface-variant">{{ Str::limit($startup->founder_team, 40) }}</td>
                            <td class="px-4 py-3.5">
                                <x-status-badge :variant="$startup->status_variant">{{ $startup->status }}</x-status-badge>
                            </td>
                            <td class="px-4 py-3.5 text-center font-mono text-xs font-semibold text-primary tabular-nums">
                                {{ $startup->products_count }}
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('startups.show', $startup) }}" target="_blank" class="rounded-lg border border-outline-variant px-2.5 py-1.5 text-xs font-semibold text-on-surface-variant hover:border-primary hover:text-primary">
                                        Lihat
                                    </a>
                                    <a href="{{ route('admin.startups.edit', $startup) }}" class="rounded-lg border border-outline-variant px-2.5 py-1.5 text-xs font-semibold text-primary hover:bg-primary-container">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('admin.startups.destroy', $startup) }}" onsubmit="return confirm('Hapus startup {{ addslashes($startup->name) }} beserta seluruh produknya?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-lg border border-outline-variant px-2.5 py-1.5 text-xs font-semibold text-error hover:bg-error-container">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-sm text-on-surface-variant">Belum ada data startup yang cocok.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $startups->links() }}
</x-admin-layout>
