<x-app-layout title="Profil Institusi">
    <x-page-hero
        eyebrow="Tentang STB"
        title="Profil Sekolah Tinggi Bisnis"
        subtitle="Mengenal sejarah, visi, misi, serta komitmen kami dalam membangun ekosistem pendidikan bisnis dan kewirausahaan mahasiswa."
        :breadcrumbs="[['label' => 'Profil Institusi']]"
    />

    {{-- Sejarah & Pengenalan --}}
    <section class="bg-white py-14 sm:py-20">
        <div class="stb-container">
            <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12">
                <div class="lg:col-span-6">
                    <div class="overflow-hidden rounded-2xl border border-outline-variant shadow-sm">
                        <img
                            src="{{ asset('images/campus-welcome.jpg') }}"
                            alt="Kampus Sekolah Tinggi Bisnis"
                            class="aspect-[4/3] w-full object-cover object-center"
                        >
                    </div>
                </div>
                <div class="lg:col-span-6">
                    <x-status-badge variant="warning" class="mb-3">Sejarah Singkat</x-status-badge>
                    <h2 class="font-display text-2xl font-extrabold text-primary sm:text-3xl">
                        Menyiapkan Generasi Pengusaha &amp; Profesional Modern
                    </h2>
                    <p class="mt-4 text-sm leading-relaxed text-on-surface-variant sm:text-base">
                        Sekolah Tinggi Bisnis (STB) didirikan sebagai institusi pendidikan tinggi yang menjawab kebutuhan dunia usaha akan lulusan yang tidak hanya kuat secara teori manajemen dan keuangan, tetapi juga berani berinovasi dan menciptakan lapangan kerja baru.
                    </p>
                    <p class="mt-3 text-sm leading-relaxed text-on-surface-variant sm:text-base">
                        Sejak awal pengembangannya, STB menjadikan Inkubator Bisnis Mahasiswa sebagai salah satu pilar utama kampus. Melalui pendampingan terstruktur bersama dosen dan praktisi industri, mahasiswa didorong untuk mengembangkan startup serta produk komersial yang relevan dengan pasar Indonesia.
                    </p>

                    <div class="mt-7 grid grid-cols-2 gap-4 sm:grid-cols-4">
                        <div class="rounded-xl border border-outline-variant bg-surface-low p-4 text-center">
                            <p class="font-mono text-2xl font-semibold text-primary tabular-nums">{{ $stats['programs'] }}</p>
                            <p class="mt-1 text-xs font-medium text-on-surface-variant">Prodi</p>
                        </div>
                        <div class="rounded-xl border border-outline-variant bg-surface-low p-4 text-center">
                            <p class="font-mono text-2xl font-semibold text-primary tabular-nums">{{ $stats['facilities'] }}</p>
                            <p class="mt-1 text-xs font-medium text-on-surface-variant">Fasilitas</p>
                        </div>
                        <div class="rounded-xl border border-outline-variant bg-surface-low p-4 text-center">
                            <p class="font-mono text-2xl font-semibold text-primary tabular-nums">{{ $stats['startups'] }}</p>
                            <p class="mt-1 text-xs font-medium text-on-surface-variant">Startup</p>
                        </div>
                        <div class="rounded-xl border border-outline-variant bg-surface-low p-4 text-center">
                            <p class="font-mono text-2xl font-semibold text-primary tabular-nums">{{ $stats['products'] }}</p>
                            <p class="mt-1 text-xs font-medium text-on-surface-variant">Produk</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Visi & Misi --}}
    <section class="border-y border-outline-variant bg-surface-low py-14 sm:py-20">
        <div class="stb-container grid grid-cols-1 gap-6 lg:grid-cols-2">
            <article class="rounded-2xl bg-primary p-7 text-white sm:p-9">
                <x-status-badge variant="solid-accent" class="mb-4">Visi</x-status-badge>
                <h2 class="font-display text-2xl font-extrabold text-white">Arah Pengembangan Institusi</h2>
                <p class="mt-4 text-sm leading-relaxed text-white/85 sm:text-base">
                    Menjadi perguruan tinggi bisnis terkemuka yang melahirkan pemimpin beretika, inovator digital, dan wirausaha berdampak melalui pendidikan terapan dan inkubasi bisnis mahasiswa yang berdaya saing nasional maupun global.
                </p>
            </article>

            <article class="rounded-2xl border border-outline-variant bg-white p-7 sm:p-9">
                <x-status-badge variant="info" class="mb-4">Misi</x-status-badge>
                <h2 class="font-display text-2xl font-extrabold text-primary">Komitmen Tridharma &amp; Inkubasi</h2>
                <ul class="mt-4 space-y-3 text-sm leading-relaxed text-on-surface-variant sm:text-base">
                    <li class="flex items-start gap-3">
                        <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-accent"></span>
                        <span>Menyelenggarakan pembelajaran bisnis yang adaptif dan terhubung dengan industri.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-accent"></span>
                        <span>Membina startup mahasiswa dari fase ideasi, MVP, hingga kesiapan komersialisasi.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-accent"></span>
                        <span>Memperluas kolaborasi riset terapan dan kemitraan UMKM serta dunia usaha.</span>
                    </li>
                </ul>
            </article>
        </div>
    </section>

    {{-- Informasi Institusi --}}
    <section class="bg-white py-14 sm:py-20">
        <div class="stb-container">
            <x-section-header
                eyebrow="Identitas Resmi"
                title="Informasi Institusi &amp; Program Studi"
                action-label="Lihat Program Studi"
                :action-url="route('programs.index')"
            />

            <div class="mt-8 grid grid-cols-1 gap-6 lg:grid-cols-12">
                <div class="overflow-hidden rounded-2xl border border-outline-variant bg-surface-low lg:col-span-5">
                    <dl class="divide-y divide-outline-variant text-sm">
                        <div class="px-5 py-4">
                            <dt class="text-xs font-semibold uppercase tracking-wide text-on-surface-variant">Nama Institusi</dt>
                            <dd class="mt-1 font-semibold text-primary">Sekolah Tinggi Bisnis (STB)</dd>
                        </div>
                        <div class="px-5 py-4">
                            <dt class="text-xs font-semibold uppercase tracking-wide text-on-surface-variant">Fokus Portal</dt>
                            <dd class="mt-1 font-semibold text-on-surface">Business &amp; Innovation Portal — Inkubator Startup &amp; Produk</dd>
                        </div>
                        <div class="px-5 py-4">
                            <dt class="text-xs font-semibold uppercase tracking-wide text-on-surface-variant">Alamat Kampus</dt>
                            <dd class="mt-1 text-on-surface">Jl. Inovasi Bisnis No. 18, Kampus Terpadu STB</dd>
                        </div>
                        <div class="px-5 py-4">
                            <dt class="text-xs font-semibold uppercase tracking-wide text-on-surface-variant">Kontak Resmi</dt>
                            <dd class="mt-1 font-mono text-xs text-primary sm:text-sm">info@stb-portal.ac.id · (022) 8420-1920</dd>
                        </div>
                    </dl>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:col-span-7">
                    @foreach ($studyPrograms as $program)
                        <div class="rounded-2xl border border-outline-variant bg-white p-5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-mono text-xs font-semibold text-primary">{{ $program->degree }}</span>
                                <x-status-badge variant="success">{{ $program->accreditation }}</x-status-badge>
                            </div>
                            <h3 class="mt-2 font-display text-lg font-bold text-primary">{{ $program->name }}</h3>
                            <p class="mt-1.5 line-clamp-2 text-xs leading-relaxed text-on-surface-variant">{{ $program->description }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
