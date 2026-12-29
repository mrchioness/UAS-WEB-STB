@php
    $isEdit = $startup->exists;
@endphp

<x-admin-layout :title="$isEdit ? 'Edit Startup' : 'Tambah Startup'">
    <div class="mx-auto max-w-3xl">
        <a href="{{ route('admin.startups.index') }}" class="mb-4 inline-flex items-center gap-1.5 text-sm font-semibold text-primary hover:text-accent-hover">
            &larr; Kembali ke Data Startup
        </a>

        <form
            method="POST"
            action="{{ $isEdit ? route('admin.startups.update', $startup) : route('admin.startups.store') }}"
            enctype="multipart/form-data"
            class="stb-card space-y-5 p-6 sm:p-8"
        >
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-12">
                <div class="sm:col-span-8">
                    <label for="name" class="mb-1.5 block text-sm font-semibold text-on-surface">Nama Startup *</label>
                    <input id="name" name="name" type="text" value="{{ old('name', $startup->name) }}" required class="w-full rounded-lg border border-outline-variant px-3.5 py-2.5 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15">
                    @error('name') <p class="mt-1 text-xs font-medium text-error">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-4">
                    <label for="code" class="mb-1.5 block text-sm font-semibold text-on-surface">Inisial (2–4 huruf)</label>
                    <input id="code" name="code" type="text" maxlength="4" value="{{ old('code', $startup->code) }}" placeholder="KL" class="w-full rounded-lg border border-outline-variant px-3.5 py-2.5 font-mono text-sm uppercase focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15">
                    @error('code') <p class="mt-1 text-xs font-medium text-error">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div>
                    <label for="slug" class="mb-1.5 block text-sm font-semibold text-on-surface">Slug (opsional, otomatis unik)</label>
                    <input id="slug" name="slug" type="text" value="{{ old('slug', $startup->slug) }}" placeholder="otomatis-dari-nama" class="w-full rounded-lg border border-outline-variant px-3.5 py-2.5 font-mono text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15">
                    @error('slug') <p class="mt-1 text-xs font-medium text-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="status" class="mb-1.5 block text-sm font-semibold text-on-surface">Status Pengembangan *</label>
                    <select id="status" name="status" required class="w-full rounded-lg border border-outline-variant px-3.5 py-2.5 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15">
                        @foreach ($statuses as $statusOption)
                            <option value="{{ $statusOption }}" @selected(old('status', $startup->status ?: 'Inkubasi Awal') === $statusOption)>{{ $statusOption }}</option>
                        @endforeach
                    </select>
                    @error('status') <p class="mt-1 text-xs font-medium text-error">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="founder_team" class="mb-1.5 block text-sm font-semibold text-on-surface">Pendiri / Tim Mahasiswa *</label>
                <input id="founder_team" name="founder_team" type="text" value="{{ old('founder_team', $startup->founder_team) }}" required placeholder="Contoh: Raka Pratama, Nadia Putri" class="w-full rounded-lg border border-outline-variant px-3.5 py-2.5 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15">
                @error('founder_team') <p class="mt-1 text-xs font-medium text-error">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div>
                    <label for="category" class="mb-1.5 block text-sm font-semibold text-on-surface">Kategori Bisnis *</label>
                    <input id="category" name="category" type="text" value="{{ old('category', $startup->category) }}" required placeholder="Minuman & F&B" class="w-full rounded-lg border border-outline-variant px-3.5 py-2.5 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15">
                    @error('category') <p class="mt-1 text-xs font-medium text-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="batch" class="mb-1.5 block text-sm font-semibold text-on-surface">Batch Inkubasi *</label>
                    <input id="batch" name="batch" type="text" value="{{ old('batch', $startup->batch ?: 'Batch 2026') }}" required placeholder="Batch 2026" class="w-full rounded-lg border border-outline-variant px-3.5 py-2.5 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15">
                    @error('batch') <p class="mt-1 text-xs font-medium text-error">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="description" class="mb-1.5 block text-sm font-semibold text-on-surface">Deskripsi Singkat *</label>
                <textarea id="description" name="description" rows="3" required class="w-full rounded-lg border border-outline-variant px-3.5 py-2.5 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15">{{ old('description', $startup->description) }}</textarea>
                @error('description') <p class="mt-1 text-xs font-medium text-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="story" class="mb-1.5 block text-sm font-semibold text-on-surface">Cerita Usaha &amp; Perjalanan Inkubasi</label>
                <textarea id="story" name="story" rows="4" class="w-full rounded-lg border border-outline-variant px-3.5 py-2.5 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15">{{ old('story', $startup->story) }}</textarea>
                @error('story') <p class="mt-1 text-xs font-medium text-error">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div>
                    <label for="email" class="mb-1.5 block text-sm font-semibold text-on-surface">Email Startup</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $startup->email) }}" class="w-full rounded-lg border border-outline-variant px-3.5 py-2.5 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15">
                    @error('email') <p class="mt-1 text-xs font-medium text-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="website_url" class="mb-1.5 block text-sm font-semibold text-on-surface">Website URL</label>
                    <input id="website_url" name="website_url" type="url" value="{{ old('website_url', $startup->website_url) }}" placeholder="https://..." class="w-full rounded-lg border border-outline-variant px-3.5 py-2.5 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15">
                    @error('website_url') <p class="mt-1 text-xs font-medium text-error">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div>
                    <label for="image" class="mb-1.5 block text-sm font-semibold text-on-surface">Foto Sampul Startup (maks. 2 MB)</label>
                    <input id="image" name="image" type="file" accept=".jpg,.jpeg,.png,.webp" class="w-full rounded-lg border border-outline-variant bg-surface-low px-3 py-2 text-xs file:mr-3 file:rounded-md file:border-0 file:bg-primary file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white">
                    @error('image') <p class="mt-1 text-xs font-medium text-error">{{ $message }}</p> @enderror
                    @if ($startup->image_url)
                        <img src="{{ $startup->image_url }}" alt="Preview foto" class="mt-2 h-24 w-36 rounded-lg border border-outline-variant object-cover">
                    @endif
                </div>

                <div>
                    <label for="logo" class="mb-1.5 block text-sm font-semibold text-on-surface">Logo Startup (maks. 1 MB)</label>
                    <input id="logo" name="logo" type="file" accept=".jpg,.jpeg,.png,.webp" class="w-full rounded-lg border border-outline-variant bg-surface-low px-3 py-2 text-xs file:mr-3 file:rounded-md file:border-0 file:bg-primary file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white">
                    @error('logo') <p class="mt-1 text-xs font-medium text-error">{{ $message }}</p> @enderror
                    @if ($startup->logo_url)
                        <img src="{{ $startup->logo_url }}" alt="Preview logo" class="mt-2 h-16 w-16 rounded-lg border border-outline-variant object-cover">
                    @endif
                </div>
            </div>

            <label class="inline-flex cursor-pointer items-center gap-2 text-sm font-medium text-on-surface">
                <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $startup->is_featured)) class="h-4 w-4 rounded border-outline-variant text-primary focus:ring-primary">
                <span>Tampilkan sebagai Highlight di Beranda</span>
            </label>

            <div class="flex flex-wrap gap-3 border-t border-outline-variant pt-5">
                <button type="submit" class="stb-btn-primary">
                    {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Data Startup' }}
                </button>
                <a href="{{ route('admin.startups.index') }}" class="stb-btn-outline">Batal</a>
            </div>
        </form>
    </div>
</x-admin-layout>
