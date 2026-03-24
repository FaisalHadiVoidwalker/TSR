<header class="sticky top-0 z-20 border-b border-slate-200/80 bg-white/90 backdrop-blur">
    <div class="flex items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">
        <div class="flex items-center gap-3">
            <button type="button" data-admin-sidebar-open class="inline-flex h-11 w-11 items-center justify-center rounded-full border border-slate-200 bg-white text-brand-dark shadow-sm transition hover:border-brand-gold hover:text-brand-gold lg:hidden">
                <i data-lucide="menu" class="h-5 w-5"></i>
            </button>

            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.28em] text-brand-gold">Admin Dashboard</p>
                <h2 class="mt-1 text-lg font-semibold text-brand-dark sm:text-2xl">{{ $pageTitle ?? 'Ringkasan' }}</h2>
            </div>
        </div>

        <div class="flex items-center gap-3 sm:gap-4">
            <div class="hidden rounded-full border border-slate-200 bg-slate-50 px-4 py-2 text-sm font-medium text-slate-600 shadow-sm sm:block">
                <span class="mr-2 text-slate-400">Jam</span>
                <span data-admin-clock>00:00:00</span>
            </div>

            <div class="rounded-full border border-slate-200 bg-white px-4 py-2 shadow-sm">
                <p class="text-xs uppercase tracking-[0.24em] text-slate-400">Admin</p>
                <p class="text-sm font-semibold text-brand-dark">{{ auth()->user()->name }}</p>
            </div>
        </div>
    </div>
</header>
