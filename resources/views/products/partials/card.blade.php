{{-- Card produk reusable untuk @foreach. --}}
<a href="{{ route('produk.detail', $product['slug']) }}"
    class="group block overflow-hidden rounded-[24px] border border-black/5 bg-white shadow-sm transition-all duration-300 hover:-translate-y-2 hover:shadow-xl sm:rounded-[28px]">
    <div class="overflow-hidden p-4">
        <div class="relative overflow-hidden rounded-[20px] bg-brand-cream sm:rounded-[24px]">
            <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}"
                class="h-56 w-full object-cover transition-transform duration-500 group-hover:scale-105 sm:h-64">

            <span
                class="absolute left-3 top-3 inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $product['status'] === 'ready' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                {{ $product['status_label'] }}
            </span>
        </div>
    </div>

    <div class="space-y-4 px-5 pb-5">
        <div class="min-w-0 space-y-2">
            <h3 class="text-pretty text-lg font-semibold text-brand-dark">{{ $product['name'] }}</h3>
            <p class="text-sm leading-7 text-slate-600">{{ $product['description'] }}</p>
        </div>

        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div class="min-w-0">
                <p class="text-xs font-medium uppercase tracking-[0.24em] text-brand-muted">Harga</p>
                <p class="mt-1 text-xl font-bold text-brand-gold">
                    Rp {{ number_format($product['price'], 0, ',', '.') }}
                </p>
            </div>

            <span
                class="inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-full bg-brand-gold px-5 py-3 text-sm font-semibold text-brand-dark transition-all duration-300 group-hover:-translate-y-0.5 group-hover:bg-[#ffc535] group-hover:shadow-lg sm:w-auto">
                Pesan Sekarang
            </span>
        </div>
    </div>
</a>
