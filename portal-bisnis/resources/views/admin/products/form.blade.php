@php
    $isEdit = $product->exists;
@endphp

<x-admin-layout :title="$isEdit ? 'Edit Produk' : 'Tambah Produk'">
    <div class="mx-auto max-w-3xl">
        <a href="{{ route('admin.products.index') }}" class="mb-4 inline-flex items-center gap-1.5 text-sm font-semibold text-primary hover:text-accent-hover">
            &larr; Kembali ke Data Produk
        </a>

        <form
            method="POST"
            action="{{ $isEdit ? route('admin.products.update', $product) : route('admin.products.store') }}"
            enctype="multipart/form-data"
            class="stb-card space-y-5 p-6 sm:p-8"
        >
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div>
                    <label for="name" class="mb-1.5 block text-sm font-semibold text-on-surface">Nama Produk *</label>
                    <input id="name" name="name" type="text" value="{{ old('name', $product->name) }}" required class="w-full rounded-lg border border-outline-variant px-3.5 py-2.5 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15">
                    @error('name') <p class="mt-1 text-xs font-medium text-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="startup_id" class="mb-1.5 block text-sm font-semibold text-on-surface">Startup Pemilik *</label>
                    <select id="startup_id" name="startup_id" required class="w-full rounded-lg border border-outline-variant px-3.5 py-2.5 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15">
                        <option value="">-- Pilih Startup --</option>
                        @foreach ($startups as $item)
                            <option value="{{ $item->id }}" @selected((string) old('startup_id', $product->startup_id) === (string) $item->id)>{{ $item->name }}</option>
                        @endforeach
                    </select>
                    @error('startup_id') <p class="mt-1 text-xs font-medium text-error">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
                <div>
                    <label for="category" class="mb-1.5 block text-sm font-semibold text-on-surface">Kategori *</label>
                    <input id="category" name="category" type="text" value="{{ old('category', $product->category) }}" required class="w-full rounded-lg border border-outline-variant px-3.5 py-2.5 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15">
                    @error('category') <p class="mt-1 text-xs font-medium text-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="price" class="mb-1.5 block text-sm font-semibold text-on-surface">Harga (Rp, opsional)</label>
                    <input id="price" name="price" type="number" min="0" step="1" value="{{ old('price', $product->price) }}" placeholder="45000" class="w-full rounded-lg border border-outline-variant px-3.5 py-2.5 font-mono text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15">
                    @error('price') <p class="mt-1 text-xs font-medium text-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="stock_status" class="mb-1.5 block text-sm font-semibold text-on-surface">Ketersediaan *</label>
                    <select id="stock_status" name="stock_status" required class="w-full rounded-lg border border-outline-variant px-3.5 py-2.5 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15">
                        @foreach (['Tersedia', 'Pre-Order', 'Habis'] as $st)
                            <option value="{{ $st }}" @selected(old('stock_status', $product->stock_status ?: 'Tersedia') === $st)>{{ $st }}</option>
                        @endforeach
                    </select>
                    @error('stock_status') <p class="mt-1 text-xs font-medium text-error">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="slug" class="mb-1.5 block text-sm font-semibold text-on-surface">Slug (opsional, otomatis unik)</label>
                <input id="slug" name="slug" type="text" value="{{ old('slug', $product->slug) }}" placeholder="otomatis-dari-nama" class="w-full rounded-lg border border-outline-variant px-3.5 py-2.5 font-mono text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15">
                @error('slug') <p class="mt-1 text-xs font-medium text-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="description" class="mb-1.5 block text-sm font-semibold text-on-surface">Deskripsi Produk *</label>
                <textarea id="description" name="description" rows="3" required class="w-full rounded-lg border border-outline-variant px-3.5 py-2.5 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15">{{ old('description', $product->description) }}</textarea>
                @error('description') <p class="mt-1 text-xs font-medium text-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="specifications" class="mb-1.5 block text-sm font-semibold text-on-surface">Spesifikasi (satu poin per baris)</label>
                <textarea id="specifications" name="specifications" rows="4" class="w-full rounded-lg border border-outline-variant px-3.5 py-2.5 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15">{{ old('specifications', $product->specifications) }}</textarea>
                @error('specifications') <p class="mt-1 text-xs font-medium text-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="image" class="mb-1.5 block text-sm font-semibold text-on-surface">Foto Produk (maks. 2 MB)</label>
                <input id="image" name="image" type="file" accept=".jpg,.jpeg,.png,.webp" class="w-full rounded-lg border border-outline-variant bg-surface-low px-3 py-2 text-xs file:mr-3 file:rounded-md file:border-0 file:bg-primary file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white">
                @error('image') <p class="mt-1 text-xs font-medium text-error">{{ $message }}</p> @enderror
                @if ($product->image_url)
                    <img src="{{ $product->image_url }}" alt="Preview produk" class="mt-2 h-24 w-32 rounded-lg border border-outline-variant object-cover">
                @endif
            </div>

            <label class="inline-flex cursor-pointer items-center gap-2 text-sm font-medium text-on-surface">
                <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured)) class="h-4 w-4 rounded border-outline-variant text-primary focus:ring-primary">
                <span>Tampilkan sebagai Produk Unggulan di Beranda</span>
            </label>

            <div class="flex flex-wrap gap-3 border-t border-outline-variant pt-5">
                <button type="submit" class="stb-btn-primary">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Data Produk' }}</button>
                <a href="{{ route('admin.products.index') }}" class="stb-btn-outline">Batal</a>
            </div>
        </form>
    </div>
</x-admin-layout>
