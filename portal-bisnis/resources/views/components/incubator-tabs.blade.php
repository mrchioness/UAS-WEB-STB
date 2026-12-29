@props([
    'active' => 'startups',
    'totalStartups' => 0,
    'totalProducts' => 0,
])

<div class="inline-flex w-full rounded-xl border border-outline-variant bg-surface-low p-1 sm:w-auto" role="tablist" aria-label="Pilih direktori inkubator">
    <a
        href="{{ route('startups.index') }}"
        role="tab"
        aria-selected="{{ $active === 'startups' ? 'true' : 'false' }}"
        class="flex-1 rounded-lg px-4 py-2 text-center text-sm font-semibold transition-colors sm:flex-none sm:px-6 {{ $active === 'startups' ? 'bg-primary text-white shadow-xs' : 'text-on-surface-variant hover:text-primary' }}"
    >
        Startup <span class="font-mono text-xs tabular-nums">({{ $totalStartups }})</span>
    </a>
    <a
        href="{{ route('products.index') }}"
        role="tab"
        aria-selected="{{ $active === 'products' ? 'true' : 'false' }}"
        class="flex-1 rounded-lg px-4 py-2 text-center text-sm font-semibold transition-colors sm:flex-none sm:px-6 {{ $active === 'products' ? 'bg-primary text-white shadow-xs' : 'text-on-surface-variant hover:text-primary' }}"
    >
        Produk <span class="font-mono text-xs tabular-nums">({{ $totalProducts }})</span>
    </a>
</div>
