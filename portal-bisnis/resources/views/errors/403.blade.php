<x-app-layout title="403 — Akses Ditolak">
    <section class="bg-surface-low py-16 sm:py-24">
        <div class="stb-container flex justify-center">
            <div class="max-w-lg rounded-2xl border border-outline-variant bg-white p-8 text-center shadow-sm sm:p-10">
                <span class="inline-flex h-16 w-16 items-center justify-center rounded-2xl bg-error-container font-mono text-2xl font-bold text-on-error-container">
                    403
                </span>
                <h1 class="mt-5 font-display text-2xl font-extrabold text-primary sm:text-3xl">
                    Akses Ditolak
                </h1>
                <p class="mt-3 text-sm leading-relaxed text-on-surface-variant sm:text-base">
                    Maaf, akun Anda tidak memiliki izin untuk mengakses halaman ini. Manajemen pengguna hanya dapat dibuka oleh Administrator.
                </p>
                <div class="mt-7 flex flex-wrap justify-center gap-3">
                    <a href="{{ auth()->check() ? route('admin.dashboard') : route('home') }}" class="stb-btn-primary">
                        Kembali ke Dashboard
                    </a>
                    <a href="{{ route('home') }}" class="stb-btn-outline">
                        Beranda Portal
                    </a>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
