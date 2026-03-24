@php
    $activePage = $activePage ?? '';
    $navLinkClass = 'text-sm font-medium text-white/85 transition-colors duration-300 hover:text-brand-gold';
    $activeNavLinkClass = 'text-sm font-medium text-brand-gold';
@endphp

{{-- Header utama yang visualnya mengikuti landing page. --}}
<header class="sticky top-0 z-50 border-b border-white/10 bg-brand-dark/95 backdrop-blur">
    <div class="mx-auto flex min-h-[60px] max-w-7xl items-center justify-between gap-3 px-4 py-2.5 sm:px-6 lg:min-h-[60px] lg:px-8">
        <a href="{{ route('katalog') }}"
            class="min-w-0 max-w-[220px] pr-3 text-pretty text-base font-semibold tracking-[0.04em] text-white transition-colors duration-300 hover:text-brand-gold sm:text-lg lg:text-xl">
            Teng - Teng Karomah
        </a>

        <nav class="hidden items-center gap-8 lg:flex">
            <a href="{{ route('katalog') }}" class="{{ $activePage === 'beranda' ? $activeNavLinkClass : $navLinkClass }}">
                Beranda
            </a>
            <a href="{{ route('katalog.produk') }}"
                class="{{ $activePage === 'katalog' ? $activeNavLinkClass : $navLinkClass }}">
                Katalog
            </a>
            <a href="{{ route('tentang') }}" class="{{ $activePage === 'tentang' ? $activeNavLinkClass : $navLinkClass }}">
                Tentang Kami
            </a>
        </nav>

        <div class="hidden items-center gap-4 lg:flex">
            <label class="flex h-10 min-w-[220px] items-center gap-3 rounded-full border border-white/15 bg-white px-4 text-sm text-brand-muted shadow-sm transition-all duration-300 focus-within:border-brand-gold focus-within:ring-2 focus-within:ring-brand-gold/30">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-brand-dark" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"></circle>
                    <path d="m21 21-4.3-4.3"></path>
                </svg>
                <input type="text" placeholder="All Categories"
                    class="w-full bg-transparent text-brand-dark outline-none placeholder:text-brand-muted">
            </label>

            <a href="{{ route('checkout') }}"
                class="relative flex h-10 w-10 items-center justify-center rounded-full border border-white/15 bg-white text-brand-dark shadow-sm transition-all duration-300 hover:-translate-y-0.5 hover:bg-brand-gold hover:text-brand-dark"
                aria-label="Keranjang">
                <span data-cart-badge
                    class="absolute -right-1.5 -top-1.5 hidden min-w-5 rounded-full bg-brand-gold px-1.5 py-0.5 text-center text-[10px] font-bold leading-none text-brand-dark shadow-sm">
                    0
                </span>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <circle cx="8" cy="21" r="1"></circle>
                    <circle cx="19" cy="21" r="1"></circle>
                    <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.72a2 2 0 0 0 2-1.58L23 6H6"></path>
                </svg>
            </a>
        </div>

        <details class="group relative lg:hidden">
            <summary
                class="inline-flex h-11 w-11 shrink-0 list-none items-center justify-center rounded-full border border-white/15 bg-white text-brand-dark shadow-sm transition-all duration-300 hover:bg-brand-gold [&::-webkit-details-marker]:hidden">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 group-open:hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path d="M4 12h16"></path>
                    <path d="M4 6h16"></path>
                    <path d="M4 18h16"></path>
                </svg>
                <svg xmlns="http://www.w3.org/2000/svg" class="hidden h-5 w-5 group-open:block" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path d="M18 6 6 18"></path>
                    <path d="m6 6 12 12"></path>
                </svg>
            </summary>

            <div class="fixed left-4 right-4 top-[76px] mx-auto max-w-sm overflow-hidden rounded-[24px] border border-white/10 bg-brand-dark shadow-2xl">
                <div class="flex max-h-[calc(100vh-92px)] flex-col gap-5 overflow-y-auto px-4 py-5 sm:px-6">
                    <label class="flex h-11 items-center gap-3 rounded-full bg-white px-4 text-brand-muted shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-brand-dark" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="8"></circle>
                            <path d="m21 21-4.3-4.3"></path>
                        </svg>
                        <input type="text" placeholder="All Categories"
                            class="w-full bg-transparent text-base text-brand-dark outline-none placeholder:text-brand-muted">
                    </label>

                    <nav class="flex flex-col gap-3">
                        <a href="{{ route('katalog') }}"
                            class="rounded-2xl border border-white/10 px-4 py-3.5 text-sm font-medium {{ $activePage === 'beranda' ? 'border-brand-gold text-brand-gold' : 'text-white transition-all duration-300 hover:border-brand-gold hover:text-brand-gold' }}">
                            Beranda
                        </a>
                        <a href="{{ route('katalog.produk') }}"
                            class="rounded-2xl border border-white/10 px-4 py-3.5 text-sm font-medium {{ $activePage === 'katalog' ? 'border-brand-gold text-brand-gold' : 'text-white transition-all duration-300 hover:border-brand-gold hover:text-brand-gold' }}">
                            Katalog
                        </a>
                        <a href="{{ route('tentang') }}"
                            class="rounded-2xl border border-white/10 px-4 py-3.5 text-sm font-medium {{ $activePage === 'tentang' ? 'border-brand-gold text-brand-gold' : 'text-white transition-all duration-300 hover:border-brand-gold hover:text-brand-gold' }}">
                            Tentang Kami
                        </a>
                    </nav>

                    <a href="{{ route('checkout') }}"
                        class="relative inline-flex h-11 items-center justify-center gap-3 rounded-full bg-brand-gold px-5 text-sm font-semibold text-brand-dark transition-all duration-300 hover:-translate-y-0.5 hover:shadow-lg">
                        <span data-cart-badge
                            class="absolute -right-1.5 -top-1.5 hidden min-w-5 rounded-full bg-white px-1.5 py-0.5 text-center text-[10px] font-bold leading-none text-brand-dark shadow-sm">
                            0
                        </span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <circle cx="8" cy="21" r="1"></circle>
                            <circle cx="19" cy="21" r="1"></circle>
                            <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.72a2 2 0 0 0 2-1.58L23 6H6"></path>
                        </svg>
                        Keranjang
                    </a>
                </div>
            </div>
        </details>
    </div>
</header>
