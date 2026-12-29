@php $isEdit = $announcement->exists; @endphp

<x-admin-layout :title="$isEdit ? 'Edit Pengumuman' : 'Tambah Pengumuman'">
    <div class="mx-auto max-w-3xl">
        <a href="{{ route('admin.announcements.index') }}" class="mb-4 inline-flex items-center gap-1.5 text-sm font-semibold text-primary hover:text-accent-hover">&larr; Kembali ke Data Pengumuman</a>

        <form method="POST" action="{{ $isEdit ? route('admin.announcements.update', $announcement) : route('admin.announcements.store') }}" class="stb-card space-y-5 p-6 sm:p-8">
            @csrf
            @if ($isEdit) @method('PUT') @endif

            <div>
                <label for="title" class="mb-1.5 block text-sm font-semibold text-on-surface">Judul Pengumuman *</label>
                <input id="title" name="title" type="text" value="{{ old('title', $announcement->title) }}" required class="w-full rounded-lg border border-outline-variant px-3.5 py-2.5 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15">
                @error('title') <p class="mt-1 text-xs font-medium text-error">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
                <div>
                    <label for="slug" class="mb-1.5 block text-sm font-semibold text-on-surface">Slug (opsional)</label>
                    <input id="slug" name="slug" type="text" value="{{ old('slug', $announcement->slug) }}" class="w-full rounded-lg border border-outline-variant px-3.5 py-2.5 font-mono text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15">
                    @error('slug') <p class="mt-1 text-xs font-medium text-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="category" class="mb-1.5 block text-sm font-semibold text-on-surface">Kategori *</label>
                    <input id="category" name="category" type="text" value="{{ old('category', $announcement->category ?: 'Akademik') }}" required class="w-full rounded-lg border border-outline-variant px-3.5 py-2.5 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15">
                    @error('category') <p class="mt-1 text-xs font-medium text-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="published_at" class="mb-1.5 block text-sm font-semibold text-on-surface">Tanggal</label>
                    <input id="published_at" name="published_at" type="date" value="{{ old('published_at', $announcement->published_at?->format('Y-m-d')) }}" class="w-full rounded-lg border border-outline-variant px-3.5 py-2.5 font-mono text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15">
                    @error('published_at') <p class="mt-1 text-xs font-medium text-error">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="summary" class="mb-1.5 block text-sm font-semibold text-on-surface">Ringkasan *</label>
                <textarea id="summary" name="summary" rows="2" required class="w-full rounded-lg border border-outline-variant px-3.5 py-2.5 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15">{{ old('summary', $announcement->summary) }}</textarea>
                @error('summary') <p class="mt-1 text-xs font-medium text-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="content" class="mb-1.5 block text-sm font-semibold text-on-surface">Isi Pengumuman *</label>
                <textarea id="content" name="content" rows="6" required class="w-full rounded-lg border border-outline-variant px-3.5 py-2.5 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15">{{ old('content', $announcement->content) }}</textarea>
                @error('content') <p class="mt-1 text-xs font-medium text-error">{{ $message }}</p> @enderror
            </div>

            <label class="inline-flex cursor-pointer items-center gap-2 text-sm font-medium text-on-surface">
                <input type="checkbox" name="is_important" value="1" @checked(old('is_important', $announcement->is_important)) class="h-4 w-4 rounded border-outline-variant text-primary focus:ring-primary">
                <span>Tandai sebagai Pengumuman Penting</span>
            </label>

            <div class="flex flex-wrap gap-3 border-t border-outline-variant pt-5">
                <button type="submit" class="stb-btn-primary">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Pengumuman' }}</button>
                <a href="{{ route('admin.announcements.index') }}" class="stb-btn-outline">Batal</a>
            </div>
        </form>
    </div>
</x-admin-layout>
