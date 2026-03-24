@php
    $currentPage = max(1, $products->currentPage());
    $lastPage = max(1, $products->lastPage());
@endphp

{{-- Pagination sederhana dengan gaya konsisten. --}}
<nav class="flex flex-wrap items-center justify-center gap-2" aria-label="Pagination">
    @for ($page = 1; $page <= $lastPage; $page++)
        <a href="{{ $products->url($page) }}"
            class="inline-flex h-10 min-w-10 items-center justify-center rounded-full border px-3 text-xs font-semibold transition-all duration-300 sm:h-11 sm:min-w-11 sm:px-4 sm:text-sm {{ $currentPage === $page ? 'border-brand-dark bg-brand-dark text-white' : 'border-brand-dark/15 bg-white text-brand-dark hover:border-brand-gold hover:bg-brand-gold' }}">
            {{ $page }}
        </a>
    @endfor

    <a href="{{ $products->hasMorePages() ? $products->nextPageUrl() : '#' }}"
        class="inline-flex h-10 items-center justify-center rounded-full border px-3 text-xs font-semibold transition-all duration-300 sm:h-11 sm:px-4 sm:text-sm {{ $products->hasMorePages() ? 'border-brand-dark/15 bg-white text-brand-dark hover:border-brand-gold hover:bg-brand-gold' : 'pointer-events-none border-brand-dark/10 bg-slate-100 text-slate-400' }}">
        Next
    </a>
</nav>
