@extends('layouts.admin')

@section('content')
    <section class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
        {{-- Widget ringkasan utama dashboard. --}}
        <article class="rounded-[28px] bg-white p-6 shadow-soft">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.22em] text-slate-400">Total Produk</p>
                    <p class="mt-3 text-4xl font-bold text-brand-dark">{{ $stats['total_products'] }}</p>
                </div>
                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-gold/20 text-brand-dark">
                    <i data-lucide="package" class="h-7 w-7"></i>
                </div>
            </div>
            <p class="mt-4 text-sm leading-7 text-slate-500">Jumlah produk aktif yang saat ini tampil di katalog.</p>
        </article>

        <article class="rounded-[28px] bg-white p-6 shadow-soft">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.22em] text-slate-400">Pesanan Hari Ini</p>
                    <p class="mt-3 text-4xl font-bold text-brand-dark">{{ $stats['today_orders'] }}</p>
                </div>
                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-gold/20 text-brand-dark">
                    <i data-lucide="receipt-text" class="h-7 w-7"></i>
                </div>
            </div>
            <p class="mt-4 text-sm leading-7 text-slate-500">Total pesanan yang masuk sejak awal hari ini.</p>
        </article>

        <article class="rounded-[28px] bg-white p-6 shadow-soft">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.22em] text-slate-400">Estimasi Pendapatan</p>
                    <p class="mt-3 text-4xl font-bold text-brand-dark">Rp {{ number_format($stats['estimated_revenue'], 0, ',', '.') }}</p>
                </div>
                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-gold/20 text-brand-dark">
                    <i data-lucide="wallet" class="h-7 w-7"></i>
                </div>
            </div>
            <p class="mt-4 text-sm leading-7 text-slate-500">Akumulasi total nilai pesanan yang tercatat di sistem.</p>
        </article>
    </section>

    <section class="mt-6 grid gap-6 xl:grid-cols-[minmax(0,1.2fr)_minmax(320px,0.8fr)]">
        {{-- Ringkasan pesanan terbaru. --}}
        <article class="rounded-[28px] bg-white p-6 shadow-soft">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.22em] text-brand-gold">Pesanan Terbaru</p>
                    <h3 class="mt-2 text-2xl font-bold text-brand-dark">Pantau pesanan yang baru masuk</h3>
                </div>
                <a href="{{ route('admin.orders') }}" class="inline-flex items-center gap-2 rounded-full border border-slate-200 px-4 py-2 text-sm font-semibold text-brand-dark transition hover:border-brand-gold hover:text-brand-gold">
                    Lihat Semua
                </a>
            </div>

            @if ($recentOrders->isEmpty())
                <div class="mt-8 rounded-[24px] border border-dashed border-slate-200 bg-slate-50 px-5 py-10 text-center">
                    <p class="text-lg font-semibold text-brand-dark">Belum ada pesanan masuk.</p>
                    <p class="mt-2 text-sm leading-7 text-slate-500">Pesanan dari checkout akan muncul otomatis di sini.</p>
                </div>
            @else
                <div class="mt-6 overflow-hidden rounded-[24px] border border-slate-100">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-100 text-sm">
                            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-[0.22em] text-slate-500">
                                <tr>
                                    <th class="px-5 py-4">ID</th>
                                    <th class="px-5 py-4">Pelanggan</th>
                                    <th class="px-5 py-4">Metode</th>
                                    <th class="px-5 py-4">Total</th>
                                    <th class="px-5 py-4">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 bg-white">
                                @foreach ($recentOrders as $order)
                                    <tr class="hover:bg-slate-50/80">
                                        <td class="px-5 py-4 font-semibold text-brand-dark">#{{ $order->id }}</td>
                                        <td class="px-5 py-4">
                                            <p class="font-medium text-brand-dark">{{ $order->nama }}</p>
                                            <p class="mt-1 text-xs text-slate-500">{{ $order->wa }}</p>
                                        </td>
                                        <td class="px-5 py-4 text-slate-600">{{ $order->metode_kirim }}</td>
                                        <td class="px-5 py-4 font-semibold text-brand-dark">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                                        <td class="px-5 py-4">
                                            <span class="inline-flex rounded-full bg-brand-gold/15 px-3 py-1 text-xs font-semibold text-brand-dark">
                                                {{ $order->status }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </article>

        {{-- Panel stok rendah. --}}
        <article class="rounded-[28px] bg-white p-6 shadow-soft">
            <p class="text-sm font-semibold uppercase tracking-[0.22em] text-brand-gold">Stok Rendah</p>
            <h3 class="mt-2 text-2xl font-bold text-brand-dark">Produk yang perlu dicek</h3>

            @if ($lowStockProducts->isEmpty())
                <div class="mt-8 rounded-[24px] border border-dashed border-emerald-200 bg-emerald-50 px-5 py-8 text-center">
                    <p class="text-lg font-semibold text-emerald-700">Stok aman</p>
                    <p class="mt-2 text-sm leading-7 text-emerald-600">Belum ada produk dengan stok rendah hari ini.</p>
                </div>
            @else
                <div class="mt-6 space-y-3">
                    @foreach ($lowStockProducts as $product)
                        <div class="flex items-center gap-4 rounded-[24px] border border-slate-100 bg-slate-50 px-4 py-4">
                            <img src="{{ $product->photo_url }}" alt="{{ $product->name }}" class="h-16 w-16 rounded-2xl object-cover">
                            <div class="min-w-0 flex-1">
                                <p class="truncate font-semibold text-brand-dark">{{ $product->name }}</p>
                                <p class="mt-1 text-sm text-slate-500">Stok tersisa: {{ $product->stock }}</p>
                            </div>
                            <span class="inline-flex rounded-full {{ $product->stock < 1 ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700' }} px-3 py-1 text-xs font-semibold">
                                {{ $product->stock < 1 ? 'Stok Habis' : 'Segera Restock' }}
                            </span>
                        </div>
                    @endforeach
                </div>
            @endif
        </article>
    </section>
@endsection
