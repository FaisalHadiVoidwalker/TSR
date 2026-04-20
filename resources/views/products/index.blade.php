@extends('layouts.store')

@section('content')
    {{-- Section judul halaman katalog. --}}
    <section class="bg-[#FFFDE7]">
        <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
            <p class="text-sm font-semibold uppercase tracking-[0.32em] text-brand-gold">Katalog</p>
            <h1 class="mt-4 text-3xl font-bold text-brand-dark sm:text-4xl lg:text-5xl">
                Katalog Produk Kami
            </h1>
            <p class="mt-4 max-w-2xl text-sm leading-7 text-slate-600 sm:text-base">
                Temukan aneka Teng-teng Karomah, olahan jagung, dan paket bal favorit dengan
                tampilan yang bersih, praktis, dan siap diintegrasikan ke Blade.
            </p>
        </div>
    </section>

    <section class="pb-[4.5rem] pt-8 sm:pb-20 lg:pb-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            {{-- Filter Section --}}
            <section class="rounded-[28px] border border-brand-gold/30 bg-white p-5 shadow-sm sm:p-6">
                <form method="GET" action="{{ route('katalog.produk') }}"
                    class="grid gap-4 lg:grid-cols-[minmax(0,1.4fr)_minmax(220px,0.7fr)_auto]">
                    <div class="space-y-2">
                        <label for="search" class="text-sm font-medium text-brand-dark">Cari Produk</label>
                        <input type="search" id="search" name="search" value="{{ $search }}"
                            placeholder="Cari nama produk..."
                            class="h-12 w-full rounded-2xl border border-brand-gold bg-white px-4 text-base text-brand-dark outline-none transition-all duration-300 placeholder:text-brand-muted focus:ring-2 focus:ring-brand-gold/30 sm:text-sm">
                    </div>

                    <div class="space-y-2">
                        <label for="category" class="text-sm font-medium text-brand-dark">Kategori</label>
                        <select id="category" name="category"
                            class="h-12 w-full rounded-2xl border border-brand-gold bg-white px-4 text-base text-brand-dark outline-none transition-all duration-300 focus:ring-2 focus:ring-brand-gold/30 sm:text-sm">
                            @foreach ($categories as $value => $label)
                                <option value="{{ $value }}" @selected($selectedCategory === $value)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex items-end">
                        <button type="submit"
                            class="inline-flex h-12 w-full items-center justify-center rounded-full bg-brand-gold px-6 text-sm font-semibold text-brand-dark transition-all duration-300 hover:-translate-y-0.5 hover:bg-[#ffc535] hover:shadow-lg lg:w-auto">
                            Terapkan
                        </button>
                    </div>
                </form>
            </section>

            {{-- Product Grid --}}
            <section class="mt-10">
                @if ($products->count() > 0)
                    <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                        {{-- Area utama daftar produk, tinggal ganti source datanya sesuai kebutuhan. --}}
                        @foreach ($products as $product)
                            @include('products.partials.card', ['product' => $product])
                        @endforeach
                    </div>
                @else
                    {{-- Empty State --}}
                    <div class="rounded-[28px] border border-dashed border-brand-gold/40 bg-white px-6 py-16 text-center shadow-sm">
                        <div class="mx-auto flex h-[4.5rem] w-[4.5rem] items-center justify-center rounded-full bg-brand-gold/15 text-brand-gold">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-9 w-9" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path d="M16.5 9.4 7.55 4.24"></path>
                                <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"></path>
                                <path d="m3.3 7 8.7 5 8.7-5"></path>
                                <path d="M12 22V12"></path>
                            </svg>
                        </div>
                        <h2 class="mt-6 text-2xl font-semibold text-slate-700">Produk belum tersedia</h2>
                        <p class="mt-3 text-sm leading-7 text-slate-500">
                            Coba ubah kata kunci pencarian atau kategori untuk melihat produk lain.
                        </p>
                    </div>
                @endif
            </section>

            {{-- Pagination --}}
            <section class="mt-10">
                @include('products.partials.pagination', ['products' => $products])
            </section>
        </div>
    </section>
@endsection
