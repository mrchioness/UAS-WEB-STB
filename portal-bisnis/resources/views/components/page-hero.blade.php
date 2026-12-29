@props([
    'eyebrow' => null,
    'title',
    'subtitle' => null,
    'breadcrumbs' => [],
])

<section class="border-b border-outline-variant bg-primary text-white">
    <div class="stb-container py-10 sm:py-14">
        @if (count($breadcrumbs) > 0)
            <nav aria-label="Breadcrumb" class="mb-4 flex flex-wrap items-center gap-2 text-xs text-white/75">
                <a href="{{ route('home') }}" class="hover:text-accent">Beranda</a>
                @foreach ($breadcrumbs as $crumb)
                    <span class="text-white/40">/</span>
                    @if (! empty($crumb['url']))
                        <a href="{{ $crumb['url'] }}" class="hover:text-accent">{{ $crumb['label'] }}</a>
                    @else
                        <span class="font-semibold text-accent">{{ $crumb['label'] }}</span>
                    @endif
                @endforeach
            </nav>
        @endif

        @if ($eyebrow)
            <x-status-badge variant="solid-accent" class="mb-3">
                {{ $eyebrow }}
            </x-status-badge>
        @endif

        <h1 class="max-w-3xl font-display text-3xl font-extrabold tracking-tight text-white sm:text-4xl">
            {{ $title }}
        </h1>

        @if ($subtitle)
            <p class="mt-3 max-w-2xl text-sm leading-relaxed text-white/80 sm:text-base">
                {{ $subtitle }}
            </p>
        @endif

        @if (trim($slot) !== '')
            <div class="mt-6">
                {{ $slot }}
            </div>
        @endif
    </div>
</section>
