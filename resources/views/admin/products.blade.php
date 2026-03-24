@extends('layouts.admin')

@section('content')
    <section class="rounded-[32px] bg-white p-6 shadow-soft">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.22em] text-brand-gold">Kelola Produk</p>
                <h3 class="mt-2 text-2xl font-bold text-brand-dark">Atur katalog produk Karomah</h3>
                <p class="mt-2 text-sm leading-7 text-slate-500">Tambah, edit, hapus, dan ubah status Ready atau Pre-Order dari satu halaman.</p>
            </div>

            <button type="button" data-product-modal-open="create" class="inline-flex items-center justify-center gap-2 rounded-full bg-brand-gold px-5 py-3 text-sm font-bold text-brand-dark transition hover:-translate-y-0.5 hover:bg-[#ffc535] hover:shadow-lg">
                <i data-lucide="plus" class="h-5 w-5"></i>
                Tambah Produk
            </button>
        </div>

        @if ($products->isEmpty())
            <div class="mt-8 rounded-[24px] border border-dashed border-slate-200 bg-slate-50 px-5 py-12 text-center">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-brand-gold/15 text-brand-dark">
                    <i data-lucide="package-plus" class="h-8 w-8"></i>
                </div>
                <p class="mt-5 text-lg font-semibold text-brand-dark">Belum ada produk.</p>
                <p class="mt-2 text-sm leading-7 text-slate-500">Gunakan tombol tambah produk untuk mulai membangun katalog admin.</p>
            </div>
        @else
            <div class="mt-8 overflow-hidden rounded-[24px] border border-slate-100">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100 text-sm">
                        <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-[0.22em] text-slate-500">
                            <tr>
                                <th class="px-5 py-4">Foto</th>
                                <th class="px-5 py-4">Nama</th>
                                <th class="px-5 py-4">Harga</th>
                                <th class="px-5 py-4">Stok</th>
                                <th class="px-5 py-4">Status</th>
                                <th class="px-5 py-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @foreach ($products as $product)
                                <tr class="hover:bg-slate-50/80">
                                    <td class="px-5 py-4">
                                        <img src="{{ $product->photo_url }}" alt="{{ $product->name }}" class="h-16 w-16 rounded-2xl object-cover">
                                    </td>
                                    <td class="px-5 py-4">
                                        <p class="font-semibold text-brand-dark">{{ $product->name }}</p>
                                        <p class="mt-1 max-w-md text-xs leading-6 text-slate-500">{{ $product->description ?: 'Belum ada deskripsi produk.' }}</p>
                                    </td>
                                    <td class="px-5 py-4 font-semibold text-brand-dark">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                    <td class="px-5 py-4">
                                        <div class="flex flex-col gap-1">
                                            <span class="font-semibold text-brand-dark">{{ $product->stock }}</span>
                                            @if ($product->stock < 1)
                                                <span class="inline-flex rounded-full bg-rose-100 px-2.5 py-1 text-[11px] font-semibold text-rose-700">Stok Habis</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-3">
                                            <label class="relative inline-flex cursor-pointer items-center">
                                                <input
                                                    type="checkbox"
                                                    class="peer sr-only"
                                                    data-product-status-toggle
                                                    data-status-url="{{ route('admin.products.status', $product) }}"
                                                    {{ $product->is_po ? '' : 'checked' }}
                                                >
                                                <span class="h-7 w-14 rounded-full bg-slate-200 transition peer-checked:bg-emerald-500"></span>
                                                <span class="absolute left-1 top-1 h-5 w-5 rounded-full bg-white transition peer-checked:translate-x-7"></span>
                                            </label>
                                            <span data-status-label class="inline-flex rounded-full {{ $product->is_po ? 'bg-amber-100 text-amber-700' : 'bg-emerald-100 text-emerald-700' }} px-3 py-1 text-xs font-semibold">
                                                {{ $product->status_label }}
                                            </span>
                                        </div>
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="flex justify-end gap-2">
                                            <button
                                                type="button"
                                                data-product-modal-open="edit"
                                                data-update-url="{{ route('admin.products.update', $product) }}"
                                                data-product-name="{{ $product->name }}"
                                                data-product-description="{{ $product->description }}"
                                                data-product-price="{{ $product->price }}"
                                                data-product-stock="{{ $product->stock }}"
                                                data-product-status="{{ $product->status_key }}"
                                                class="inline-flex items-center gap-2 rounded-full border border-slate-200 px-4 py-2 text-xs font-semibold text-brand-dark transition hover:border-brand-gold hover:text-brand-gold"
                                            >
                                                <i data-lucide="pencil-line" class="h-4 w-4"></i>
                                                Edit
                                            </button>

                                            <form method="POST" action="{{ route('admin.products.delete', $product) }}" onsubmit="return confirm('Hapus produk ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center gap-2 rounded-full border border-rose-200 px-4 py-2 text-xs font-semibold text-rose-700 transition hover:bg-rose-50">
                                                    <i data-lucide="trash-2" class="h-4 w-4"></i>
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </section>

    {{-- Modal tambah/edit produk. --}}
    <div id="productModal" class="pointer-events-none fixed inset-0 z-50 flex items-center justify-center bg-brand-dark/50 px-4 opacity-0 transition-opacity duration-300">
        <div id="productModalDialog" class="relative w-full max-w-3xl translate-y-4 rounded-[32px] bg-white p-6 shadow-[0_28px_80px_rgba(26,36,33,0.18)] transition-transform duration-300 sm:p-7">
            <button type="button" data-product-modal-close class="absolute right-4 top-4 inline-flex h-11 w-11 items-center justify-center rounded-full border border-slate-200 text-slate-500 transition hover:border-brand-gold hover:text-brand-gold">
                <i data-lucide="x" class="h-5 w-5"></i>
            </button>

            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.22em] text-brand-gold">Form Produk</p>
                <h3 id="productModalTitle" class="mt-2 text-2xl font-bold text-brand-dark">Tambah Produk</h3>
            </div>

            <form id="productForm" method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data" class="mt-6 space-y-5">
                @csrf
                <input type="hidden" id="productFormMethod" name="_method" value="">

                <div class="grid gap-5 sm:grid-cols-2">
                    <div class="space-y-2 sm:col-span-2">
                        <label for="productName" class="text-sm font-semibold text-brand-dark">Nama Produk</label>
                        <input id="productName" name="name" type="text" required class="h-12 w-full rounded-2xl border border-slate-200 px-4 text-sm outline-none transition focus:border-brand-gold focus:ring-4 focus:ring-brand-gold/15">
                    </div>

                    <div class="space-y-2 sm:col-span-2">
                        <label for="productDescription" class="text-sm font-semibold text-brand-dark">Deskripsi</label>
                        <textarea id="productDescription" name="description" rows="4" class="w-full rounded-[24px] border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-brand-gold focus:ring-4 focus:ring-brand-gold/15"></textarea>
                    </div>

                    <div class="space-y-2">
                        <label for="productPrice" class="text-sm font-semibold text-brand-dark">Harga</label>
                        <input id="productPrice" name="price" type="number" min="0" required class="h-12 w-full rounded-2xl border border-slate-200 px-4 text-sm outline-none transition focus:border-brand-gold focus:ring-4 focus:ring-brand-gold/15">
                    </div>

                    <div class="space-y-2">
                        <label for="productStock" class="text-sm font-semibold text-brand-dark">Stok</label>
                        <input id="productStock" name="stock" type="number" min="0" required class="h-12 w-full rounded-2xl border border-slate-200 px-4 text-sm outline-none transition focus:border-brand-gold focus:ring-4 focus:ring-brand-gold/15">
                    </div>

                    <div class="space-y-2">
                        <label for="productStatus" class="text-sm font-semibold text-brand-dark">Status</label>
                        <select id="productStatus" name="status" class="h-12 w-full rounded-2xl border border-slate-200 px-4 text-sm outline-none transition focus:border-brand-gold focus:ring-4 focus:ring-brand-gold/15">
                            <option value="ready">Ready</option>
                            <option value="pre_order">Pre-Order</option>
                        </select>
                    </div>

                    <div class="space-y-2">
                        <label for="productPhoto" class="text-sm font-semibold text-brand-dark">Foto Produk</label>
                        <input id="productPhoto" name="foto" type="file" accept="image/*" class="block w-full rounded-2xl border border-dashed border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-500 file:mr-4 file:rounded-full file:border-0 file:bg-brand-dark file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-brand-gold hover:file:text-brand-dark">
                    </div>
                </div>

                <div class="flex flex-col gap-3 sm:flex-row sm:justify-end">
                    <button type="button" data-product-modal-close class="inline-flex min-h-[48px] items-center justify-center rounded-full border border-slate-200 px-5 py-3 text-sm font-semibold text-brand-dark transition hover:border-brand-gold hover:text-brand-gold">
                        Batal
                    </button>
                    <button type="submit" class="inline-flex min-h-[48px] items-center justify-center rounded-full bg-brand-gold px-5 py-3 text-sm font-bold text-brand-dark transition hover:-translate-y-0.5 hover:bg-[#ffc535] hover:shadow-lg">
                        Simpan Produk
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (() => {
            const modal = document.getElementById('productModal');
            const modalDialog = document.getElementById('productModalDialog');
            const modalTitle = document.getElementById('productModalTitle');
            const form = document.getElementById('productForm');
            const methodField = document.getElementById('productFormMethod');
            const nameInput = document.getElementById('productName');
            const descriptionInput = document.getElementById('productDescription');
            const priceInput = document.getElementById('productPrice');
            const stockInput = document.getElementById('productStock');
            const statusInput = document.getElementById('productStatus');
            const photoInput = document.getElementById('productPhoto');

            if (!modal || !form) {
                return;
            }

            const openModal = (mode, button = null) => {
                form.reset();
                photoInput.value = '';

                if (mode === 'edit' && button) {
                    modalTitle.textContent = 'Edit Produk';
                    form.action = button.dataset.updateUrl;
                    methodField.value = 'PUT';
                    nameInput.value = button.dataset.productName ?? '';
                    descriptionInput.value = button.dataset.productDescription ?? '';
                    priceInput.value = button.dataset.productPrice ?? '';
                    stockInput.value = button.dataset.productStock ?? '';
                    statusInput.value = button.dataset.productStatus ?? 'ready';
                } else {
                    modalTitle.textContent = 'Tambah Produk';
                    form.action = "{{ route('admin.products.store') }}";
                    methodField.value = '';
                    statusInput.value = 'ready';
                }

                modal.classList.remove('pointer-events-none', 'opacity-0');
                modal.classList.add('opacity-100');
                modalDialog.classList.remove('translate-y-4');
                modalDialog.classList.add('translate-y-0');
                document.body.classList.add('overflow-hidden');
            };

            const closeModal = () => {
                modal.classList.add('pointer-events-none', 'opacity-0');
                modal.classList.remove('opacity-100');
                modalDialog.classList.add('translate-y-4');
                modalDialog.classList.remove('translate-y-0');
                document.body.classList.remove('overflow-hidden');
            };

            document.querySelectorAll('[data-product-modal-open]').forEach((button) => {
                button.addEventListener('click', () => openModal(button.dataset.productModalOpen, button));
            });

            document.querySelectorAll('[data-product-modal-close]').forEach((button) => {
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

            document.querySelectorAll('[data-product-status-toggle]').forEach((toggle) => {
                toggle.addEventListener('change', async () => {
                    const checkedNow = toggle.checked;
                    const statusLabel = toggle.closest('td')?.querySelector('[data-status-label]');

                    try {
                        const response = await fetch(toggle.dataset.statusUrl, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                Accept: 'application/json',
                            },
                        });

                        if (!response.ok) {
                            throw new Error('Status gagal diperbarui.');
                        }

                        const result = await response.json();
                        toggle.checked = result.status === 'ready';

                        if (statusLabel) {
                            statusLabel.textContent = result.label;
                            statusLabel.className = `inline-flex rounded-full px-3 py-1 text-xs font-semibold ${result.status === 'ready' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700'}`;
                        }
                    } catch (error) {
                        toggle.checked = !checkedNow;
                        window.alert('Status produk belum berhasil diubah. Silakan coba lagi.');
                    }
                });
            });
        })();
    </script>
@endpush
