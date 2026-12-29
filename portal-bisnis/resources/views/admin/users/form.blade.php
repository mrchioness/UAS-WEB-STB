@php $isEdit = $user->exists; @endphp

<x-admin-layout :title="$isEdit ? 'Edit Pengguna' : 'Tambah Pengguna'">
    <div class="mx-auto max-w-2xl">
        <a href="{{ route('admin.users.index') }}" class="mb-4 inline-flex items-center gap-1.5 text-sm font-semibold text-primary hover:text-accent-hover">&larr; Kembali ke Manajemen Pengguna</a>

        <form method="POST" action="{{ $isEdit ? route('admin.users.update', $user) : route('admin.users.store') }}" class="stb-card space-y-5 p-6 sm:p-8">
            @csrf
            @if ($isEdit) @method('PUT') @endif

            <div>
                <label for="name" class="mb-1.5 block text-sm font-semibold text-on-surface">Nama Lengkap *</label>
                <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required class="w-full rounded-lg border border-outline-variant px-3.5 py-2.5 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15">
                @error('name') <p class="mt-1 text-xs font-medium text-error">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div>
                    <label for="email" class="mb-1.5 block text-sm font-semibold text-on-surface">Email *</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required class="w-full rounded-lg border border-outline-variant px-3.5 py-2.5 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15">
                    @error('email') <p class="mt-1 text-xs font-medium text-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="role" class="mb-1.5 block text-sm font-semibold text-on-surface">Role Pengguna *</label>
                    <select id="role" name="role" required class="w-full rounded-lg border border-outline-variant px-3.5 py-2.5 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15">
                        <option value="editor" @selected(old('role', $user->role ?: 'editor') === 'editor')>Editor (Kelola Konten)</option>
                        <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin (Akses Penuh)</option>
                    </select>
                    @error('role') <p class="mt-1 text-xs font-medium text-error">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div>
                    <label for="password" class="mb-1.5 block text-sm font-semibold text-on-surface">
                        Password {{ $isEdit ? '(kosongkan jika tidak diubah)' : '*' }}
                    </label>
                    <input id="password" name="password" type="password" {{ $isEdit ? '' : 'required' }} class="w-full rounded-lg border border-outline-variant px-3.5 py-2.5 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15">
                    @error('password') <p class="mt-1 text-xs font-medium text-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="password_confirmation" class="mb-1.5 block text-sm font-semibold text-on-surface">Konfirmasi Password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" {{ $isEdit ? '' : 'required' }} class="w-full rounded-lg border border-outline-variant px-3.5 py-2.5 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15">
                </div>
            </div>

            <div class="flex flex-wrap gap-3 border-t border-outline-variant pt-5">
                <button type="submit" class="stb-btn-primary">{{ $isEdit ? 'Simpan Perubahan' : 'Tambah Pengguna' }}</button>
                <a href="{{ route('admin.users.index') }}" class="stb-btn-outline">Batal</a>
            </div>
        </form>
    </div>
</x-admin-layout>
