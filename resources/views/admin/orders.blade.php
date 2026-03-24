@extends('layouts.admin')

@section('content')
    <section class="rounded-[32px] bg-white p-6 shadow-soft">
        <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.22em] text-brand-gold">Pesanan Masuk</p>
                <h3 class="mt-2 text-2xl font-bold text-brand-dark">Data pesanan dari checkout</h3>
                <p class="mt-2 text-sm leading-7 text-slate-500">Pesanan yang tersimpan dari Frame 3 akan otomatis tampil pada tabel ini.</p>
            </div>
        </div>

        @if ($orders->isEmpty())
            <div class="mt-8 rounded-[24px] border border-dashed border-slate-200 bg-slate-50 px-5 py-12 text-center">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-brand-gold/15 text-brand-dark">
                    <i data-lucide="inbox" class="h-8 w-8"></i>
                </div>
                <p class="mt-5 text-lg font-semibold text-brand-dark">Belum ada pesanan.</p>
                <p class="mt-2 text-sm leading-7 text-slate-500">Setelah pelanggan checkout, data pesanan akan muncul di sini.</p>
            </div>
        @else
            <div class="mt-8 overflow-hidden rounded-[24px] border border-slate-100">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100 text-sm">
                        <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-[0.22em] text-slate-500">
                            <tr>
                                <th class="px-5 py-4">ID Pesanan</th>
                                <th class="px-5 py-4">Nama Pelanggan</th>
                                <th class="px-5 py-4">Metode Kirim</th>
                                <th class="px-5 py-4">Total</th>
                                <th class="px-5 py-4">Status</th>
                                <th class="px-5 py-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @foreach ($orders as $order)
                                <tr class="hover:bg-slate-50/80">
                                    <td class="px-5 py-4 font-semibold text-brand-dark">#{{ $order->id }}</td>
                                    <td class="px-5 py-4">
                                        <p class="font-semibold text-brand-dark">{{ $order->nama }}</p>
                                        <p class="mt-1 text-xs text-slate-500">{{ $order->wa }}</p>
                                    </td>
                                    <td class="px-5 py-4 text-slate-600">{{ $order->metode_kirim }}</td>
                                    <td class="px-5 py-4 font-semibold text-brand-dark">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                                    <td class="px-5 py-4">
                                        <span class="inline-flex rounded-full bg-brand-gold/15 px-3 py-1 text-xs font-semibold text-brand-dark">
                                            {{ $order->status }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="flex justify-end">
                                            <button type="button" data-order-detail-open data-order-template="order-detail-{{ $order->id }}" class="inline-flex items-center gap-2 rounded-full border border-slate-200 px-4 py-2 text-xs font-semibold text-brand-dark transition hover:border-brand-gold hover:text-brand-gold">
                                                <i data-lucide="eye" class="h-4 w-4"></i>
                                                Lihat Detail
                                            </button>
                                        </div>

                                        <template id="order-detail-{{ $order->id }}">
                                            <div class="grid gap-4 md:grid-cols-2">
                                                <div class="rounded-[22px] bg-brand-cream px-4 py-4">
                                                    <p class="text-xs font-semibold uppercase tracking-[0.22em] text-slate-500">Alamat</p>
                                                    <p class="mt-3 text-sm leading-7 text-brand-dark">{{ $order->alamat }}</p>
                                                </div>
                                                <div class="rounded-[22px] bg-brand-cream px-4 py-4">
                                                    <p class="text-xs font-semibold uppercase tracking-[0.22em] text-slate-500">Catatan</p>
                                                    <p class="mt-3 text-sm leading-7 text-brand-dark">{{ $order->catatan ?: 'Tidak ada catatan.' }}</p>
                                                </div>
                                                <div class="rounded-[22px] bg-brand-cream px-4 py-4 md:col-span-2">
                                                    <p class="text-xs font-semibold uppercase tracking-[0.22em] text-slate-500">Item Pesanan</p>
                                                    <ul class="mt-3 space-y-2 text-sm text-brand-dark">
                                                        @forelse ($order->items as $item)
                                                            <li>- {{ $item->qty }}x {{ $item->nama_produk }} <span class="text-slate-500">(Rp {{ number_format($item->harga, 0, ',', '.') }})</span></li>
                                                        @empty
                                                            <li class="text-slate-500">Belum ada detail item.</li>
                                                        @endforelse
                                                    </ul>
                                                </div>
                                            </div>
                                        </template>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </section>

    {{-- Modal detail pesanan. --}}
    <div id="orderDetailModal" class="pointer-events-none fixed inset-0 z-50 flex items-center justify-center bg-brand-dark/50 px-4 opacity-0 transition-opacity duration-300">
        <div id="orderDetailDialog" class="relative w-full max-w-3xl translate-y-4 rounded-[32px] bg-white p-6 shadow-[0_28px_80px_rgba(26,36,33,0.18)] transition-transform duration-300 sm:p-7">
            <button type="button" data-order-detail-close class="absolute right-4 top-4 inline-flex h-11 w-11 items-center justify-center rounded-full border border-slate-200 text-slate-500 transition hover:border-brand-gold hover:text-brand-gold">
                <i data-lucide="x" class="h-5 w-5"></i>
            </button>

            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.22em] text-brand-gold">Detail Pesanan</p>
                <h3 class="mt-2 text-2xl font-bold text-brand-dark">Informasi lengkap pesanan</h3>
            </div>

            <div id="orderDetailContent" class="mt-6"></div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (() => {
            const modal = document.getElementById('orderDetailModal');
            const dialog = document.getElementById('orderDetailDialog');
            const content = document.getElementById('orderDetailContent');

            if (!modal || !dialog || !content) {
                return;
            }

            const openModal = (templateId) => {
                const template = document.getElementById(templateId);

                if (!template) {
                    return;
                }

                content.innerHTML = template.innerHTML;
                modal.classList.remove('pointer-events-none', 'opacity-0');
                modal.classList.add('opacity-100');
                dialog.classList.remove('translate-y-4');
                dialog.classList.add('translate-y-0');
                document.body.classList.add('overflow-hidden');
            };

            const closeModal = () => {
                modal.classList.add('pointer-events-none', 'opacity-0');
                modal.classList.remove('opacity-100');
                dialog.classList.add('translate-y-4');
                dialog.classList.remove('translate-y-0');
                document.body.classList.remove('overflow-hidden');
            };

            document.querySelectorAll('[data-order-detail-open]').forEach((button) => {
                button.addEventListener('click', () => openModal(button.dataset.orderTemplate));
            });

            document.querySelectorAll('[data-order-detail-close]').forEach((button) => {
                button.addEventListener('click', closeModal);
            });

            modal.addEventListener('click', (event) => {
                if (event.target === modal) {
                    closeModal();
                }
            });

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && !modal.classList.contains('pointer-events-none')) {
                    closeModal();
                }
            });
        })();
    </script>
@endpush
