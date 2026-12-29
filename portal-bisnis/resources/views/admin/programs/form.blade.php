@php $isEdit = $program->exists; @endphp

<x-admin-layout :title="$isEdit ? 'Edit Program Studi' : 'Tambah Program Studi'">
    <div class="mx-auto max-w-3xl">
        <a href="{{ route('admin.programs.index') }}" class="mb-4 inline-flex items-center gap-1.5 text-sm font-semibold text-primary hover:text-accent-hover">&larr; Kembali ke Data Program Studi</a>

        <form method="POST" action="{{ $isEdit ? route('admin.programs.update', $program) : route('admin.programs.store') }}" class="stb-card space-y-5 p-6 sm:p-8">
            @csrf
            @if ($isEdit) @method('PUT') @endif

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-12">
                <div class="sm:col-span-8">
                    <label for="name" class="mb-1.5 block text-sm font-semibold text-on-surface">Nama Program Studi *</label>
                    <input id="name" name="name" type="text" value="{{ old('name', $program->name) }}" required class="w-full rounded-lg border border-outline-variant px-3.5 py-2.5 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15">
                    @error('name') <p class="mt-1 text-xs font-medium text-error">{{ $message }}</p> @enderror
                </div>
                <div class="sm:col-span-4">
                    <label for="degree" class="mb-1.5 block text-sm font-semibold text-on-surface">Jenjang *</label>
                    <input id="degree" name="degree" type="text" value="{{ old('degree', $program->degree ?: 'S1') }}" required class="w-full rounded-lg border border-outline-variant px-3.5 py-2.5 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15">
                    @error('degree') <p class="mt-1 text-xs font-medium text-error">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
                <div>
                    <label for="accreditation" class="mb-1.5 block text-sm font-semibold text-on-surface">Akreditasi *</label>
                    <input id="accreditation" name="accreditation" type="text" value="{{ old('accreditation', $program->accreditation ?: 'Baik Sekali') }}" required class="w-full rounded-lg border border-outline-variant px-3.5 py-2.5 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15">
                    @error('accreditation') <p class="mt-1 text-xs font-medium text-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="duration" class="mb-1.5 block text-sm font-semibold text-on-surface">Durasi *</label>
                    <input id="duration" name="duration" type="text" value="{{ old('duration', $program->duration ?: '4 Tahun (8 Semester)') }}" required class="w-full rounded-lg border border-outline-variant px-3.5 py-2.5 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15">
                    @error('duration') <p class="mt-1 text-xs font-medium text-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="icon" class="mb-1.5 block text-sm font-semibold text-on-surface">Ikon *</label>
                    <select id="icon" name="icon" required class="w-full rounded-lg border border-outline-variant px-3.5 py-2.5 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15">
                        @foreach (['briefcase' => 'Briefcase', 'chart' => 'Grafik', 'globe' => 'Digital/Globe', 'rocket' => 'Inovasi/Rocket', 'academic' => 'Akademik'] as $val => $label)
                            <option value="{{ $val }}" @selected(old('icon', $program->icon ?: 'briefcase') === $val)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div>
                    <label for="slug" class="mb-1.5 block text-sm font-semibold text-on-surface">Slug (opsional)</label>
                    <input id="slug" name="slug" type="text" value="{{ old('slug', $program->slug) }}" class="w-full rounded-lg border border-outline-variant px-3.5 py-2.5 font-mono text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15">
                    @error('slug') <p class="mt-1 text-xs font-medium text-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="sort_order" class="mb-1.5 block text-sm font-semibold text-on-surface">Urutan Tampil</label>
                    <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $program->sort_order ?? 0) }}" class="w-full rounded-lg border border-outline-variant px-3.5 py-2.5 font-mono text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15">
                </div>
            </div>

            <div>
                <label for="description" class="mb-1.5 block text-sm font-semibold text-on-surface">Deskripsi *</label>
                <textarea id="description" name="description" rows="4" required class="w-full rounded-lg border border-outline-variant px-3.5 py-2.5 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15">{{ old('description', $program->description) }}</textarea>
                @error('description') <p class="mt-1 text-xs font-medium text-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="career_prospects" class="mb-1.5 block text-sm font-semibold text-on-surface">Prospek Karier</label>
                <textarea id="career_prospects" name="career_prospects" rows="2" class="w-full rounded-lg border border-outline-variant px-3.5 py-2.5 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15">{{ old('career_prospects', $program->career_prospects) }}</textarea>
            </div>

            <label class="inline-flex cursor-pointer items-center gap-2 text-sm font-medium text-on-surface">
                <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $program->exists ? $program->is_featured : true)) class="h-4 w-4 rounded border-outline-variant text-primary focus:ring-primary">
                <span>Tampilkan di Beranda</span>
            </label>

            <div class="flex flex-wrap gap-3 border-t border-outline-variant pt-5">
                <button type="submit" class="stb-btn-primary">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Program Studi' }}</button>
                <a href="{{ route('admin.programs.index') }}" class="stb-btn-outline">Batal</a>
            </div>
        </form>
    </div>
</x-admin-layout>
