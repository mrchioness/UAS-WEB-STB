<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ $description ?? 'Portal resmi Sekolah Tinggi Bisnis (STB) dengan fokus pada pendidikan bisnis, kewirausahaan, dan inkubator startup serta produk mahasiswa.' }}">
    <title>{{ isset($title) ? $title.' — STB Business & Innovation Portal' : 'STB — Business & Innovation Portal' }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-surface text-on-surface">
    <x-navbar />

    @if (session('status'))
        <div
            x-data="{ show: true }"
            x-show="show"
            x-transition.opacity
            class="border-b border-success/20 bg-success-container text-on-success-container"
            role="status"
        >
            <div class="stb-container flex items-center justify-between gap-4 py-3 text-sm font-medium">
                <span>{{ session('status') }}</span>
                <button type="button" @click="show = false" class="rounded p-1 hover:bg-success/10" aria-label="Tutup notifikasi">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
    @endif

    <main class="flex-1">
        {{ $slot }}
    </main>

    <x-footer />
</body>
</html>
