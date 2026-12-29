@php $isEdit = $facility->exists; @endphp

<x-admin-layout :title="$isEdit ? 'Edit Fasilitas' : 'Tambah Fasilitas'">
    <div class="mx-auto max-w-3xl">
        <a href="{{ route('admin.facilities.index') }}" class="mb-4 inline-flex items-center gap-1.5 text-sm font-semibold text-primary hover:text-accent-hover">&larr; Kembali ke Data Fasilitas</a>

        <form method="POST" action="{{ $isEdit ? route('admin.facilities.update', $facility) : route('admin.facilities.store') }}" enctype="multipart/form-data" class="stb-card space-y-5 p-6 sm:p-8">
            @csrf
            @if ($isEdit) @method('PUT') @endif

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div>
                    <label for="name" class="mb-1.5 block text-sm font-semibold text-on-surface">Nama Fasilitas *</label>
                    <input id="name" name="name" type="text" value="{{ old('name', $facility->name) }}" required class="w-full rounded-lg border border-outline-variant px-3.5 py-2.5 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15">
                    @error('name') <p class="mt-1 text-xs font-medium text-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="category" class="mb-1.5 block text-sm font-semibold text-on-surface">Kategori *</label>
                    <input id="category" name="category" type="text" value="{{ old('category', $facility->category ?: 'Akademik') }}" required class="w-full rounded-lg border border-outline-variant px-3.5 py-2.5 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15">
                    @error('category') <p class="mt-1 text-xs font-medium text-error">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
                <div>
                    <label for="location" class="mb-1.5 block text-sm font-semibold text-on-surface">Lokasi</label>
                    <input id="location" name="location" type="text" value="{{ old('location', $facility->location) }}" class="w-full rounded-lg border border-outline-variant px-3.5 py-2.5 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15">
                </div>
                <div>
                    <label for="capacity" class="mb-1.5 block text-sm font-semibold text-on-surface">Kapasitas</label>
                    <input id="capacity" name="capacity" type="text" value="{{ old('capacity', $facility->capacity) }}" placeholder="100 Mahasiswa" class="w-full rounded-lg border border-outline-variant px-3.5 py-2.5 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15">
                </div>
                <div>
                    <label for="sort_order" class="mb-1.5 block text-sm font-semibold text-on-surface">Urutan</label>
                    <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $facility->sort_order ?? 0) }}" class="w-full rounded-lg border border-outline-variant px-3.5 py-2.5 font-mono text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15">
                </div>
            </div>

            <div>
                <label for="slug" class="mb-1.5 block text-sm font-semibold text-on-surface">Slug (opsional)</label>
                <input id="slug" name="slug" type="text" value="{{ old('slug', $facility->slug) }}" class="w-full rounded-lg border border-outline-variant px-3.5 py-2.5 font-mono text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15">
                @error('slug') <p class="mt-1 text-xs font-medium text-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="description" class="mb-1.5 block text-sm font-semibold text-on-surface">Deskripsi *</label>
                <textarea id="description" name="description" rows="4" required class="w-full rounded-lg border border-outline-variant px-3.5 py-2.5 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15">{{ old('description', $facility->description) }}</textarea>
                @error('description') <p class="mt-1 text-xs font-medium text-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="image" class="mb-1.5 block text-sm font-semibold text-on-surface">Foto Fasilitas (maks. 2 MB)</label>
                <input id="image" name="image" type="file" accept=".jpg,.jpeg,.png,.webp" class="w-full rounded-lg border border-outline-variant bg-surface-low px-3 py-2 text-xs file:mr-3 file:rounded-md file:border-0 file:bg-primary file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white">
                @error('image') <p class="mt-1 text-xs font-medium text-error">{{ $message }}</p> @enderror
                @if ($facility->image_url)
                    <img src="{{ $facility->image_url }}" alt="Preview fasilitas" class="mt-2 h-24 w-36 rounded-lg border border-outline-variant object-cover">
                @endif
            </div>

            <label class="inline-flex cursor-pointer items-center gap-2 text-sm font-medium text-on-surface">
                <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $facility->exists ? $facility->is_featured : true)) class="h-4 w-4 rounded border-outline-variant text-primary focus:ring-primary">
                <span>Tampilkan di Beranda</span>
            </label>

            <div class="flex flex-wrap gap-3 border-t border-outline-variant pt-5">
                <button type="submit" class="stb-btn-primary">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Fasilitas' }}</button>
                <a href="{{ route('admin.facilities.index') }}" class="stb-btn-outline">Batal</a>
            </div>
        </form>
    </div>
</x-admin-layout>
