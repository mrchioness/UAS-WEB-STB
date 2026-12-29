<x-app-layout title="Login Portal">
    <section class="bg-surface-low py-12 sm:py-20">
        <div class="stb-container flex justify-center">
            <div class="grid w-full max-w-4xl grid-cols-1 overflow-hidden rounded-2xl border border-outline-variant bg-white shadow-sm md:grid-cols-12">
                {{-- Left Navy Panel --}}
                <div class="flex flex-col justify-between bg-primary p-7 text-white sm:p-10 md:col-span-5">
                    <div>
                        <div class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-accent font-display text-2xl font-extrabold text-primary">
                            S
                        </div>
                        <h1 class="mt-6 font-display text-2xl font-extrabold leading-tight text-white">
                            STB Business &amp; Innovation Portal
                        </h1>
                        <p class="mt-3 text-sm leading-relaxed text-white/80">
                            Masuk menggunakan akun institusi Anda untuk mengakses sesi terdaftar pada portal Sekolah Tinggi Bisnis.
                        </p>
                    </div>
                    <p class="mt-8 border-t border-white/15 pt-4 text-xs text-white/70">
                        Pengunjung umum dapat mengakses seluruh halaman berita, startup, dan katalog produk tanpa perlu login.
                    </p>
                </div>

                {{-- Right Login Form --}}
                <div class="p-7 sm:p-10 md:col-span-7">
                    <h2 class="font-display text-2xl font-extrabold text-primary">Masuk ke Akun</h2>
                    <p class="mt-1 text-sm text-on-surface-variant">
                        Silakan masukkan email institusi dan kata sandi Anda.
                    </p>

                    <form method="POST" action="{{ route('login.attempt') }}" class="mt-6 space-y-5">
                        @csrf

                        <div>
                            <label for="email" class="mb-1.5 block text-sm font-semibold text-on-surface">
                                Email Institusi
                            </label>
                            <input
                                id="email"
                                name="email"
                                type="email"
                                value="{{ old('email') }}"
                                required
                                autofocus
                                autocomplete="email"
                                placeholder="nama@stb-portal.ac.id"
                                class="w-full rounded-lg border border-outline-variant bg-white px-3.5 py-2.5 text-sm text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15"
                            >
                            @error('email')
                                <p class="mt-1.5 text-xs font-medium text-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div x-data="{ showPass: false }">
                            <label for="password" class="mb-1.5 block text-sm font-semibold text-on-surface">
                                Password
                            </label>
                            <div class="relative">
                                <input
                                    id="password"
                                    name="password"
                                    :type="showPass ? 'text' : 'password'"
                                    required
                                    autocomplete="current-password"
                                    placeholder="Masukkan password"
                                    class="w-full rounded-lg border border-outline-variant bg-white px-3.5 py-2.5 pr-11 text-sm text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15"
                                >
                                <button
                                    type="button"
                                    @click="showPass = !showPass"
                                    :aria-label="showPass ? 'Sembunyikan password' : 'Lihat password'"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-xs font-semibold text-on-surface-variant hover:text-primary"
                                >
                                    <span x-text="showPass ? 'Tutup' : 'Lihat'"></span>
                                </button>
                            </div>
                            @error('password')
                                <p class="mt-1.5 text-xs font-medium text-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <label class="inline-flex cursor-pointer items-center gap-2 text-sm text-on-surface-variant">
                            <input type="checkbox" name="remember" class="h-4 w-4 rounded border-outline-variant text-primary focus:ring-primary">
                            <span>Ingat sesi saya</span>
                        </label>

                        <button type="submit" class="stb-btn-primary w-full py-3">
                            Masuk ke Portal
                        </button>
                    </form>

                    <div class="mt-6 border-t border-outline-variant pt-4 text-center">
                        <a href="{{ route('home') }}" class="text-sm font-semibold text-primary hover:text-accent-hover">
                            &larr; Kembali ke Beranda
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
