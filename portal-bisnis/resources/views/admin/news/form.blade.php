@php $isEdit = $news->exists; @endphp

<x-admin-layout :title="$isEdit ? 'Edit Berita' : 'Tambah Berita'">
    <div class="mx-auto max-w-3xl">
        <a href="{{ route('admin.news.index') }}" class="mb-4 inline-flex items-center gap-1.5 text-sm font-semibold text-primary hover:text-accent-hover">&larr; Kembali ke Data Berita</a>

        <form method="POST" action="{{ $isEdit ? route('admin.news.update', $news) : route('admin.news.store') }}" enctype="multipart/form-data" class="stb-card space-y-5 p-6 sm:p-8">
            @csrf
            @if ($isEdit) @method('PUT') @endif

            <div>
                <label for="title" class="mb-1.5 block text-sm font-semibold text-on-surface">Judul Berita *</label>
                <input id="title" name="title" type="text" value="{{ old('title', $news->title) }}" required class="w-full rounded-lg border border-outline-variant px-3.5 py-2.5 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15">
                @error('title') <p class="mt-1 text-xs font-medium text-error">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div>
                    <label for="slug" class="mb-1.5 block text-sm font-semibold text-on-surface">Slug (opsional, otomatis unik)</label>
                    <input id="slug" name="slug" type="text" value="{{ old('slug', $news->slug) }}" class="w-full rounded-lg border border-outline-variant px-3.5 py-2.5 font-mono text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15">
                    @error('slug') <p class="mt-1 text-xs font-medium text-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="category" class="mb-1.5 block text-sm font-semibold text-on-surface">Kategori *</label>
                    <input id="category" name="category" type="text" value="{{ old('category', $news->category ?: 'Berita Kampus') }}" required class="w-full rounded-lg border border-outline-variant px-3.5 py-2.5 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15">
                    @error('category') <p class="mt-1 text-xs font-medium text-error">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div>
                    <label for="author_name" class="mb-1.5 block text-sm font-semibold text-on-surface">Penulis *</label>
                    <input id="author_name" name="author_name" type="text" value="{{ old('author_name', $news->author_name ?: auth()->user()->name) }}" required class="w-full rounded-lg border border-outline-variant px-3.5 py-2.5 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15">
                    @error('author_name') <p class="mt-1 text-xs font-medium text-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="published_at" class="mb-1.5 block text-sm font-semibold text-on-surface">Tanggal Publikasi</label>
                    <input id="published_at" name="published_at" type="date" value="{{ old('published_at', $news->published_at?->format('Y-m-d')) }}" class="w-full rounded-lg border border-outline-variant px-3.5 py-2.5 font-mono text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15">
                    @error('published_at') <p class="mt-1 text-xs font-medium text-error">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="excerpt" class="mb-1.5 block text-sm font-semibold text-on-surface">Ringkasan Singkat *</label>
                <textarea id="excerpt" name="excerpt" rows="2" required class="w-full rounded-lg border border-outline-variant px-3.5 py-2.5 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15">{{ old('excerpt', $news->excerpt) }}</textarea>
                @error('excerpt') <p class="mt-1 text-xs font-medium text-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="content" class="mb-1.5 block text-sm font-semibold text-on-surface">Isi Berita *</label>
                <textarea id="content" name="content" rows="7" required class="w-full rounded-lg border border-outline-variant px-3.5 py-2.5 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15">{{ old('content', $news->content) }}</textarea>
                @error('content') <p class="mt-1 text-xs font-medium text-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="image" class="mb-1.5 block text-sm font-semibold text-on-surface">Gambar Berita (maks. 2 MB)</label>
                <input id="image" name="image" type="file" accept=".jpg,.jpeg,.png,.webp" class="w-full rounded-lg border border-outline-variant bg-surface-low px-3 py-2 text-xs file:mr-3 file:rounded-md file:border-0 file:bg-primary file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white">
                @error('image') <p class="mt-1 text-xs font-medium text-error">{{ $message }}</p> @enderror
                @if ($news->image_url)
                    <img src="{{ $news->image_url }}" alt="Preview berita" class="mt-2 h-24 w-40 rounded-lg border border-outline-variant object-cover">
                @endif
            </div>

            <div class="flex flex-wrap gap-3 border-t border-outline-variant pt-5">
                <button type="submit" class="stb-btn-primary">{{ $isEdit ? 'Simpan Perubahan' : 'Terbitkan Berita' }}</button>
                <a href="{{ route('admin.news.index') }}" class="stb-btn-outline">Batal</a>
            </div>
        </form>
    </div>
</x-admin-layout>
