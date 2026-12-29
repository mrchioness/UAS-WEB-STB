<x-admin-layout title="Data Produk Mahasiswa">
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <p class="text-sm text-on-surface-variant">Kelola katalog produk yang terhubung dengan masing-masing startup mahasiswa.</p>
        <a href="{{ route('admin.products.create') }}" class="stb-btn-accent shrink-0 self-start sm:self-auto">
            + Tambah Produk
        </a>
    </div>

    <form method="GET" action="{{ route('admin.products.index') }}" class="mb-6 flex flex-col gap-3 rounded-2xl border border-outline-variant bg-white p-4 sm:flex-row">
        <input
            type="search"
            name="q"
            value="{{ request('q') }}"
            placeholder="Cari nama produk atau kategori..."
            class="flex-1 rounded-lg border border-outline-variant px-3.5 py-2 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15"
        >
        <select name="startup_id" class="rounded-lg border border-outline-variant px-3.5 py-2 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15 sm:w-56">
            <option value="">Semua Startup</option>
            @foreach ($startups as $item)
                <option value="{{ $item->id }}" @selected((string) request('startup_id') === (string) $item->id)>{{ $item->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="stb-btn-primary">Filter</button>
        @if (request()->hasAny(['q', 'startup_id']))
            <a href="{{ route('admin.products.index') }}" class="stb-btn-outline">Reset</a>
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
                        <th class="px-5 py-3.5">Produk</th>
                        <th class="px-4 py-3.5">Startup Pemilik</th>
                        <th class="px-4 py-3.5">Harga</th>
                        <th class="px-4 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($products as $product)
                        <tr class="hover:bg-surface-low/60">
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    @if ($product->image_url)
                                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="h-10 w-10 shrink-0 rounded-lg border border-outline-variant object-cover">
                                    @endif
                                    <div class="min-w-0">
                                        <p class="truncate font-semibold text-primary">{{ $product->name }}</p>
                                        <p class="truncate text-xs text-on-surface-variant">{{ $product->category }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3.5 text-xs font-medium text-on-surface">{{ $product->startup?->name ?? '-' }}</td>
                            <td class="px-4 py-3.5 font-mono text-xs font-semibold text-primary tabular-nums">{{ $product->formatted_price ?? '-' }}</td>
                            <td class="px-4 py-3.5">
                                <x-status-badge :variant="$product->stock_status === 'Tersedia' ? 'success' : ($product->stock_status === 'Habis' ? 'danger' : 'warning')">
                                    {{ $product->stock_status }}
                                </x-status-badge>
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('products.show', $product) }}" target="_blank" class="rounded-lg border border-outline-variant px-2.5 py-1.5 text-xs font-semibold text-on-surface-variant hover:border-primary hover:text-primary">
                                        Lihat
                                    </a>
                                    <a href="{{ route('admin.products.edit', $product) }}" class="rounded-lg border border-outline-variant px-2.5 py-1.5 text-xs font-semibold text-primary hover:bg-primary-container">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Hapus produk {{ addslashes($product->name) }}?');">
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
                            <td colspan="5" class="px-5 py-10 text-center text-sm text-on-surface-variant">Belum ada data produk yang cocok.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $products->links() }}
</x-admin-layout>
