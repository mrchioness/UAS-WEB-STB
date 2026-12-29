@props([
    'title' => 'Data belum tersedia',
    'description' => 'Coba ubah filter atau kata kunci pencarian Anda untuk melihat hasil lainnya.',
    'resetUrl' => null,
    'resetLabel' => 'Reset Pencarian',
])

<div class="rounded-2xl border border-dashed border-outline-variant bg-surface-low px-6 py-12 text-center">
    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-primary-container text-primary">
        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0Z"/>
        </svg>
    </div>
    <h3 class="mt-4 font-display text-lg font-bold text-primary">{{ $title }}</h3>
    <p class="mx-auto mt-1.5 max-w-md text-sm text-on-surface-variant">{{ $description }}</p>
    @if ($resetUrl)
        <a href="{{ $resetUrl }}" class="stb-btn-outline mt-5">
            {{ $resetLabel }}
        </a>
    @endif
</div>
