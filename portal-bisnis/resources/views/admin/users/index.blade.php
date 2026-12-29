<x-admin-layout title="Manajemen Pengguna">
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <p class="text-sm text-on-surface-variant">Khusus Administrator: kelola akun pengguna dan pengaturan role Admin/Editor.</p>
        <a href="{{ route('admin.users.create') }}" class="stb-btn-accent shrink-0 self-start sm:self-auto">+ Tambah Pengguna</a>
    </div>

    <form method="GET" action="{{ route('admin.users.index') }}" class="mb-6 flex flex-col gap-3 rounded-2xl border border-outline-variant bg-white p-4 sm:flex-row">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama atau email pengguna..." class="flex-1 rounded-lg border border-outline-variant px-3.5 py-2 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15">
        <select name="role" class="rounded-lg border border-outline-variant px-3.5 py-2 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15 sm:w-44">
            <option value="">Semua Role</option>
            <option value="admin" @selected(request('role') === 'admin')>Admin</option>
            <option value="editor" @selected(request('role') === 'editor')>Editor</option>
        </select>
        <button type="submit" class="stb-btn-primary">Filter</button>
        @if (request()->hasAny(['q', 'role'])) <a href="{{ route('admin.users.index') }}" class="stb-btn-outline">Reset</a> @endif
    </form>

    <div class="stb-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[640px] border-collapse text-left text-sm">
                <thead class="border-b border-outline-variant bg-surface-low text-xs font-semibold text-on-surface-variant">
                    <tr>
                        <th class="px-5 py-3.5">Nama</th>
                        <th class="px-4 py-3.5">Email</th>
                        <th class="px-4 py-3.5">Role</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($users as $item)
                        <tr class="hover:bg-surface-low/60">
                            <td class="px-5 py-3.5 font-semibold text-primary">
                                {{ $item->name }}
                                @if ($item->id === auth()->id())
                                    <span class="ml-1 text-[11px] font-medium text-on-surface-variant">(Anda)</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 font-mono text-xs text-on-surface-variant">{{ $item->email }}</td>
                            <td class="px-4 py-3.5">
                                <x-status-badge :variant="$item->isAdmin() ? 'solid-accent' : 'info'">{{ $item->role_label }}</x-status-badge>
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.users.edit', $item) }}" class="rounded-lg border border-outline-variant px-2.5 py-1.5 text-xs font-semibold text-primary hover:bg-primary-container">Edit</a>
                                    @if ($item->id !== auth()->id())
                                        <form method="POST" action="{{ route('admin.users.destroy', $item) }}" onsubmit="return confirm('Hapus pengguna {{ addslashes($item->name) }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-lg border border-outline-variant px-2.5 py-1.5 text-xs font-semibold text-error hover:bg-error-container">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-5 py-10 text-center text-sm text-on-surface-variant">Belum ada pengguna.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $users->links() }}
</x-admin-layout>
