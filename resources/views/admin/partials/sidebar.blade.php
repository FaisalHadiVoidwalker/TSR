@php
    $adminLinkClass = 'flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-medium transition-all duration-300 hover:bg-white/10 hover:text-brand-gold';
    $adminActiveLinkClass = 'bg-white/10 text-brand-gold shadow-sm';
@endphp

<div data-admin-overlay class="pointer-events-none fixed inset-0 z-30 bg-brand-dark/40 opacity-0 transition-opacity duration-300 lg:hidden"></div>

<aside data-admin-sidebar class="fixed inset-y-0 left-0 z-40 flex w-72 -translate-x-full flex-col border-r border-white/10 bg-brand-dark text-white shadow-2xl transition-transform duration-300 lg:translate-x-0">
    <div class="flex items-center justify-between border-b border-white/10 px-5 py-5">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.26em] text-brand-gold">Admin Panel</p>
            <h1 class="mt-2 text-lg font-semibold">Teng-Teng Karomah</h1>
        </div>

        <button type="button" data-admin-sidebar-close class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-white/10 text-white transition hover:border-brand-gold hover:text-brand-gold lg:hidden">
            <i data-lucide="x" class="h-5 w-5"></i>
        </button>
    </div>

    <nav class="flex-1 space-y-2 px-4 py-6">
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? $adminActiveLinkClass : '' }} {{ $adminLinkClass }}">
            <i data-lucide="layout-dashboard" class="h-5 w-5"></i>
            <span>Ringkasan</span>
        </a>
        <a href="{{ route('admin.products') }}" class="{{ request()->routeIs('admin.products*') ? $adminActiveLinkClass : '' }} {{ $adminLinkClass }}">
            <i data-lucide="package-search" class="h-5 w-5"></i>
            <span>Kelola Produk</span>
        </a>
        <a href="{{ route('admin.orders') }}" class="{{ request()->routeIs('admin.orders') ? $adminActiveLinkClass : '' }} {{ $adminLinkClass }}">
            <i data-lucide="shopping-bag" class="h-5 w-5"></i>
            <span>Pesanan Masuk</span>
        </a>
    </nav>

    <div class="border-t border-white/10 px-4 py-5">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="flex w-full items-center gap-3 rounded-2xl px-4 py-3 text-sm font-medium text-white transition-all duration-300 hover:bg-white/10 hover:text-brand-gold">
                <i data-lucide="log-out" class="h-5 w-5"></i>
                <span>Logout</span>
            </button>
        </form>
    </div>
</aside>
