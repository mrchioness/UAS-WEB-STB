<x-app-layout title="Program Studi">
    <x-page-hero
        eyebrow="Akademik"
        title="Program Studi Sekolah Tinggi Bisnis"
        subtitle="Pilihan program sarjana yang dirancang untuk mencetak pemimpin bisnis, analis keuangan, dan wirausaha modern."
        :breadcrumbs="[['label' => 'Program Studi']]"
    />

    <section class="bg-surface-low py-12 sm:py-16">
        <div class="stb-container">
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                @foreach ($studyPrograms as $program)
                    <article class="stb-card flex h-full flex-col p-6 sm:p-8">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <x-status-badge variant="solid-navy">{{ $program->degree }}</x-status-badge>
                            <x-status-badge variant="success">Akreditasi {{ $program->accreditation }}</x-status-badge>
                        </div>

                        <h2 class="mt-5 font-display text-2xl font-extrabold text-primary">{{ $program->name }}</h2>
                        <p class="mt-1 font-mono text-xs font-medium text-on-surface-variant">{{ $program->duration }}</p>

                        <p class="mt-4 flex-1 text-sm leading-relaxed text-on-surface-variant sm:text-base">
                            {{ $program->description }}
                        </p>

                        @if ($program->career_prospects)
                            <div class="mt-6 rounded-xl border border-outline-variant bg-surface-low p-4">
                                <p class="text-xs font-semibold uppercase tracking-wide text-primary">Prospek Karier</p>
                                <p class="mt-1 text-sm text-on-surface-variant">{{ $program->career_prospects }}</p>
                            </div>
                        @endif
                    </article>
                @endforeach
            </div>
        </div>
    </section>
</x-app-layout>
