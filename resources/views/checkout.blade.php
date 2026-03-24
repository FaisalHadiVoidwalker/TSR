<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout Pesanan | Teng - Teng Karomah</title>

    {{-- Vite CSS - Includes compiled Tailwind CSS --}}
    @vite('resources/css/app.css')

    {{-- Font utama. --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>

<body class="min-h-screen overflow-x-hidden bg-[linear-gradient(180deg,#fffdf6_0%,#ffffff_100%)] font-sans text-slate-900">
    {{-- Header halaman checkout. --}}
    <header class="bg-brand-dark text-white">
        <div class="mx-auto flex min-h-[64px] max-w-7xl items-center justify-between gap-3 px-4 sm:min-h-[68px] sm:px-6 lg:px-8">
            <a href="{{ route('katalog') }}"
                class="max-w-[190px] text-pretty text-sm font-semibold leading-5 tracking-[0.04em] transition-colors duration-300 hover:text-brand-gold sm:max-w-none sm:text-lg lg:text-xl">
                Teng - Teng Karomah
            </a>

            <a href="{{ route('checkout') }}"
                class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3 py-2 text-sm font-semibold transition-all duration-300 hover:bg-white/15 sm:gap-3 sm:px-4">
                <span class="relative inline-flex h-9 w-9 items-center justify-center rounded-full bg-white text-brand-dark">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <circle cx="8" cy="21" r="1"></circle>
                        <circle cx="19" cy="21" r="1"></circle>
                        <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.72a2 2 0 0 0 2-1.58L23 6H6"></path>
                    </svg>
                    <span id="headerCartBadge"
                        class="absolute -right-1.5 -top-1.5 hidden min-w-[1.25rem] rounded-full bg-brand-gold px-1.5 py-0.5 text-center text-[10px] font-bold leading-none text-brand-dark">
                        0
                    </span>
                </span>
                <span class="hidden sm:inline">My Cart</span>
            </a>
        </div>
    </header>

    {{-- Title bar utama. --}}
    <section class="bg-brand-title">
        <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 sm:py-7 lg:px-8">
            <a href="{{ route('katalog.produk') }}"
                class="inline-flex items-center gap-2 rounded-full border border-brand-dark/10 bg-white/40 px-4 py-2 text-sm font-semibold text-brand-dark transition-all duration-300 hover:-translate-y-0.5 hover:border-brand-gold hover:bg-white/60">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path d="m15 18-6-6 6-6"></path>
                </svg>
                Kembali ke Katalog
            </a>
            <h1 class="mt-2 text-2xl font-bold text-brand-dark sm:text-4xl lg:text-5xl">
                Checkout Pesanan
            </h1>
            <p class="mt-2 max-w-2xl text-sm leading-7 text-brand-dark/75">
                Pastikan alamat dan metode pengiriman sudah sesuai sebelum pesanan dikonfirmasi.
            </p>
        </div>
    </section>

    {{-- Layout checkout dua kolom yang responsif. --}}
    <main class="py-6 sm:py-10 lg:py-12">
        <div class="mx-auto grid max-w-7xl gap-5 px-4 sm:gap-6 lg:grid-cols-[minmax(0,1.15fr)_minmax(340px,0.85fr)] lg:px-8">
            {{-- Kolom kiri: form pemesan. --}}
            <section class="rounded-[28px] border border-black/5 bg-white p-4 shadow-soft sm:rounded-[32px] sm:p-7 lg:p-8">
                <div class="max-w-2xl">
                    <p class="text-sm font-semibold uppercase tracking-[0.28em] text-brand-gold">Data Pemesan</p>
                    <h2 class="mt-3 text-xl font-bold text-brand-dark sm:text-3xl">
                        Lengkapi informasi pengiriman Anda
                    </h2>
                    <p class="mt-3 text-sm leading-7 text-slate-600">
                        Form ini disusun agar mudah dipindah ke Laravel Blade dan nantinya bisa disambungkan ke session cart.
                    </p>
                </div>

                {{-- Form checkout sekarang tersambung ke endpoint Laravel. --}}
                <form id="checkoutForm" action="{{ route('order.process') }}" method="POST" class="mt-8 space-y-5">
                    @csrf

                    <div class="space-y-2">
                        <label for="namaLengkap" class="text-sm font-semibold text-brand-dark">Nama Lengkap</label>
                        <input id="namaLengkap" name="nama_lengkap" type="text" autocomplete="name" required
                            placeholder="Masukkan nama lengkap"
                            class="h-[52px] w-full rounded-full border border-slate-200 px-5 text-base text-brand-dark outline-none transition-all duration-300 placeholder:text-slate-400 focus:border-brand-gold focus:ring-4 focus:ring-brand-gold/15 sm:text-sm">
                    </div>

                    <div class="space-y-2">
                        <label for="nomorWhatsapp" class="text-sm font-semibold text-brand-dark">Nomor WhatsApp (Aktif)</label>
                        <input id="nomorWhatsapp" name="nomor_whatsapp" type="tel" inputmode="numeric" autocomplete="tel" required
                            placeholder="08xxxxxxxxxx"
                            class="h-[52px] w-full rounded-full border border-slate-200 px-5 text-base text-brand-dark outline-none transition-all duration-300 placeholder:text-slate-400 focus:border-brand-gold focus:ring-4 focus:ring-brand-gold/15 sm:text-sm">
                    </div>

                    <div class="space-y-2">
                        <label for="alamatLengkap" class="text-sm font-semibold text-brand-dark">Alamat Lengkap (Dusun, RT/RW)</label>
                        <input id="alamatLengkap" name="alamat_lengkap" type="text" autocomplete="street-address" required
                            placeholder="Contoh: Dusun Karanganyar RT 02/RW 05"
                            class="h-[52px] w-full rounded-full border border-slate-200 px-5 text-base text-brand-dark outline-none transition-all duration-300 placeholder:text-slate-400 focus:border-brand-gold focus:ring-4 focus:ring-brand-gold/15 sm:text-sm">
                    </div>

                    <div class="space-y-2">
                        <label for="desaKecamatan" class="text-sm font-semibold text-brand-dark">Desa & Kecamatan</label>
                        <input id="desaKecamatan" name="desa_kecamatan" type="text" autocomplete="address-level2" required
                            placeholder="Contoh: Malausma, Majalengka"
                            class="h-[52px] w-full rounded-full border border-slate-200 px-5 text-base text-brand-dark outline-none transition-all duration-300 placeholder:text-slate-400 focus:border-brand-gold focus:ring-4 focus:ring-brand-gold/15 sm:text-sm">
                    </div>

                    <div class="space-y-2">
                        <label for="catatanPesanan" class="text-sm font-semibold text-brand-dark">Catatan Pesanan</label>
                        <textarea id="catatanPesanan" name="catatan_pesanan" rows="5"
                            placeholder="Tambahkan catatan khusus jika ada"
                            class="w-full rounded-[24px] border border-slate-200 px-5 py-4 text-base text-brand-dark outline-none transition-all duration-300 placeholder:text-slate-400 focus:border-brand-gold focus:ring-4 focus:ring-brand-gold/15 sm:rounded-[28px] sm:text-sm"></textarea>
                    </div>

                    <input type="hidden" id="cartPayloadInput" name="cart_payload">
                    <input type="hidden" id="subtotalInput" name="subtotal">
                    <input type="hidden" id="shippingCostInput" name="shipping_cost">
                    <input type="hidden" id="totalInput" name="total">

                    {{-- Metode pengiriman harus di dalam form agar value dikirim ke server --}}
                    <div class="mt-6 border-t border-slate-200 pt-6">
                        <p class="text-sm font-semibold uppercase tracking-[0.28em] text-slate-500">Metode Pengiriman</p>

                        <div class="mt-4 space-y-3">
                            <label
                                class="flex cursor-pointer flex-col gap-3 rounded-[24px] border border-slate-200 px-4 py-4 transition-all duration-300 hover:border-brand-gold hover:bg-brand-cream/40 sm:flex-row sm:items-start sm:justify-between">
                                <span class="flex items-start gap-3">
                                    <input type="radio" name="shipping_method" value="regular" class="mt-1 h-4 w-4 shrink-0 accent-brand-dark" checked>
                                    <span class="flex-1">
                                        <span class="block text-sm font-semibold text-brand-dark">Reguler (Kirim Sekarang)</span>
                                        <span class="mt-1 block text-sm leading-6 text-slate-500">Ongkir standar untuk pengiriman langsung.</span>
                                    </span>
                                </span>
                                <span class="pl-7 text-sm font-bold text-brand-dark sm:pl-0">Rp 5.000</span>
                            </label>

                            <label
                                class="flex cursor-pointer flex-col gap-3 rounded-[24px] border border-slate-200 px-4 py-4 transition-all duration-300 hover:border-brand-gold hover:bg-brand-cream/40 sm:flex-row sm:items-start sm:justify-between">
                                <span class="flex items-start gap-3">
                                    <input type="radio" name="shipping_method" value="kolektif" class="mt-1 h-4 w-4 shrink-0 accent-brand-dark">
                                    <span class="flex-1">
                                        <span class="block text-sm font-semibold text-brand-dark">Kolektif Desa (Hemat!)</span>
                                        <span class="mt-1 block text-sm leading-6 text-slate-500">Jadwal Senin & Kamis</span>
                                        <span class="mt-2 inline-flex rounded-full bg-brand-gold px-3 py-1 text-xs font-bold uppercase tracking-[0.2em] text-brand-dark">
                                            Gratis
                                        </span>
                                    </span>
                                </span>
                                <span class="pl-7 text-sm font-bold text-emerald-600 sm:pl-0">Rp 0</span>
                            </label>
                        </div>
                    </div>

                    <p id="submitMessage"
                        class="hidden rounded-[24px] border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-medium text-emerald-700">
                    </p>
                </form>
            </section>

            {{-- Kolom kanan: ringkasan cart dan total. --}}
            <aside class="lg:sticky lg:top-6 lg:self-start">
                <section class="overflow-hidden rounded-[28px] border border-black/5 bg-white shadow-soft sm:rounded-[32px]">
                    <div class="border-b border-slate-100 px-4 py-5 sm:px-6">
                        <p class="text-sm font-semibold uppercase tracking-[0.28em] text-brand-gold">Ringkasan</p>
                        <h2 class="mt-3 text-xl font-bold text-brand-dark sm:text-2xl">Pesanan Anda</h2>
                    </div>

                    {{-- Daftar item cart dari localStorage. --}}
                    <div class="px-4 py-5 sm:px-6">
                        <div id="emptyCartState"
                            class="hidden rounded-[24px] border border-dashed border-brand-gold/35 bg-brand-cream px-5 py-8 text-center">
                            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-brand-gold/20 text-brand-dark">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path d="M6 6h15l-1.5 9h-12Z"></path>
                                    <path d="M6 6 5 3H2"></path>
                                    <circle cx="9" cy="20" r="1"></circle>
                                    <circle cx="18" cy="20" r="1"></circle>
                                </svg>
                            </div>
                            <p class="mt-4 text-base font-semibold text-brand-dark">Keranjang kosong</p>
                            <p class="mt-2 text-sm leading-7 text-slate-500">
                                Tambahkan produk terlebih dahulu agar ringkasan checkout tampil di sini.
                            </p>
                        </div>

                        <div id="cartItemsContainer" class="space-y-3"></div>

                        {{-- Ringkasan nominal. --}}
                        <div class="mt-6 space-y-4 rounded-[24px] bg-brand-cream px-4 py-5 sm:rounded-[28px] sm:px-5">
                            <div class="flex items-center justify-between gap-4 text-sm text-slate-600">
                                <span>Subtotal</span>
                                <span id="subtotalValue" class="text-right font-semibold text-brand-dark">Rp 0</span>
                            </div>
                            <div class="flex items-center justify-between gap-4 text-sm text-slate-600">
                                <span>Ongkir</span>
                                <span id="shippingValue" class="text-right font-semibold text-brand-dark">Rp 5.000</span>
                            </div>
                            <div class="flex items-center justify-between gap-4 border-t border-brand-dark/10 pt-4">
                                <span class="text-base font-semibold text-brand-dark">Total Bayar</span>
                                <span id="totalValue" class="text-right text-xl font-bold text-brand-dark sm:text-2xl">Rp 0</span>
                            </div>
                        </div>

                        <button type="submit" form="checkoutForm" id="confirmOrderButton"
                            class="mt-6 inline-flex min-h-[52px] w-full items-center justify-center rounded-full bg-brand-gold px-6 py-3 text-sm font-bold text-brand-dark transition-all duration-300 hover:-translate-y-0.5 hover:bg-[#ffc535] hover:shadow-lg">
                            Konfirmasi Pesanan
                        </button>
                    </div>
                </section>
            </aside>
        </div>
    </main>

    <script>
        // State checkout berbasis localStorage, mudah dipindah ke session cart Laravel nanti.
        const cartStorageKeys = ['cart', 'karomah-cart'];
        const lastOrderStorageKey = 'karomah-last-order';
        const editOrderStorageKey = 'karomah-edit-order';
        let cart = [];
        let subtotal = 0;
        let ongkir = 5000;

        const cartItemsContainer = document.getElementById('cartItemsContainer');
        const emptyCartState = document.getElementById('emptyCartState');
        const subtotalValue = document.getElementById('subtotalValue');
        const shippingValue = document.getElementById('shippingValue');
        const totalValue = document.getElementById('totalValue');
        const headerCartBadge = document.getElementById('headerCartBadge');
        const confirmOrderButton = document.getElementById('confirmOrderButton');
        const checkoutForm = document.getElementById('checkoutForm');
        const submitMessage = document.getElementById('submitMessage');
        const cartPayloadInput = document.getElementById('cartPayloadInput');
        const subtotalInput = document.getElementById('subtotalInput');
        const shippingCostInput = document.getElementById('shippingCostInput');
        const totalInput = document.getElementById('totalInput');

        function formatRupiah(value) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0,
            }).format(Number(value) || 0);
        }

        function readCartFromStorage() {
            for (const key of cartStorageKeys) {
                try {
                    const rawValue = window.localStorage.getItem(key);

                    if (!rawValue) {
                        continue;
                    }

                    const parsedValue = JSON.parse(rawValue);

                    if (Array.isArray(parsedValue)) {
                        if (key !== 'cart') {
                            window.localStorage.setItem('cart', rawValue);
                        }

                        return parsedValue;
                    }
                } catch (error) {
                    // Abaikan value yang rusak lalu lanjut ke key berikutnya.
                }
            }

            return [];
        }

        function readLastOrderFromStorage() {
            try {
                const rawValue = window.sessionStorage.getItem(lastOrderStorageKey);

                if (!rawValue) {
                    return null;
                }

                const parsedValue = JSON.parse(rawValue);
                return parsedValue && typeof parsedValue === 'object' ? parsedValue : null;
            } catch (error) {
                return null;
            }
        }

        function shouldPrefillLastOrder() {
            return window.sessionStorage.getItem(editOrderStorageKey) === '1';
        }

        function clearCartStorage() {
            cartStorageKeys.forEach((key) => {
                window.localStorage.removeItem(key);
            });
        }

        function persistCartStorage() {
            const serializedCart = JSON.stringify(cart);

            cartStorageKeys.forEach((key) => {
                window.localStorage.setItem(key, serializedCart);
            });
        }

        function normalizeCartItem(item, index) {
            return {
                id: item.id ?? index + 1,
                nama: item.nama ?? item.name ?? 'Produk Karomah',
                harga: Number(item.harga ?? item.price ?? 0),
                qty: Math.max(1, Number(item.qty ?? 1)),
                gambar: item.gambar ?? item.image ?? '/img/hero-product.png',
            };
        }

        function updateHeaderBadge() {
            const totalItem = cart.reduce((sum, item) => sum + item.qty, 0);

            headerCartBadge.textContent = totalItem;
            headerCartBadge.classList.toggle('hidden', totalItem < 1);
        }

        function calculateSubtotal() {
            subtotal = cart.reduce((sum, item) => sum + (item.harga * item.qty), 0);
            return subtotal;
        }

        function getSelectedShippingMethod() {
            return document.querySelector('input[name="shipping_method"]:checked')?.value ?? 'regular';
        }

        function updateShippingCost() {
            ongkir = getSelectedShippingMethod() === 'kolektif' ? 0 : 5000;
            shippingValue.textContent = formatRupiah(ongkir);
            totalValue.textContent = formatRupiah(subtotal + ongkir);
        }

        function removeCartItem(itemId) {
            cart = cart.filter((item) => String(item.id) !== String(itemId));
            submitMessage.classList.add('hidden');

            if (cart.length) {
                persistCartStorage();
            } else {
                clearCartStorage();
            }

            calculateSubtotal();
            updateHeaderBadge();
            renderCartItems();
        }

        function renderCartItems() {
            cartItemsContainer.innerHTML = '';

            if (!cart.length) {
                emptyCartState.classList.remove('hidden');
                confirmOrderButton.disabled = true;
                confirmOrderButton.classList.add('cursor-not-allowed', 'opacity-60');
                submitMessage.classList.add('hidden');
                subtotalValue.textContent = formatRupiah(0);
                shippingValue.textContent = formatRupiah(0);
                totalValue.textContent = formatRupiah(0);
                return;
            }

            emptyCartState.classList.add('hidden');
            confirmOrderButton.disabled = false;
            confirmOrderButton.classList.remove('cursor-not-allowed', 'opacity-60');

            cart.forEach((item) => {
                const itemElement = document.createElement('article');
                itemElement.className = 'rounded-[22px] border border-slate-100 bg-white p-3.5 shadow-sm sm:rounded-[24px]';
                itemElement.innerHTML = `
                    <div class="flex items-start gap-3">
                        <img src="${item.gambar}" alt="${item.nama}" class="h-[68px] w-[68px] shrink-0 rounded-[18px] object-cover bg-brand-cream sm:h-[72px] sm:w-[72px]">
                        <div class="min-w-0 flex-1">
                            <div class="flex items-start justify-between gap-3">
                                <p class="text-sm font-semibold leading-6 text-brand-dark">${item.qty}x ${item.nama}</p>
                                <button
                                    type="button"
                                    data-remove-id="${item.id}"
                                    class="remove-cart-item inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-full border border-slate-200 text-slate-500 transition-all duration-300 hover:border-red-200 hover:bg-red-50 hover:text-red-500"
                                    aria-label="Hapus ${item.nama}"
                                    title="Hapus produk"
                                >
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path d="M18 6 6 18"></path>
                                        <path d="m6 6 12 12"></path>
                                    </svg>
                                </button>
                            </div>
                            <div class="mt-2 flex flex-col gap-1 text-sm text-slate-500 sm:flex-row sm:items-center sm:justify-between sm:gap-3">
                                <span>${formatRupiah(item.harga)} / item</span>
                                <span class="font-bold text-brand-dark">${formatRupiah(item.harga * item.qty)}</span>
                            </div>
                        </div>
                    </div>
                `;

                cartItemsContainer.appendChild(itemElement);
            });

            cartItemsContainer.querySelectorAll('.remove-cart-item').forEach((button) => {
                button.addEventListener('click', () => {
                    removeCartItem(button.dataset.removeId);
                });
            });

            subtotalValue.textContent = formatRupiah(calculateSubtotal());
            updateShippingCost();
        }

        function buildOrderData() {
            const formData = new FormData(checkoutForm);
            const total = subtotal + ongkir;
            const nama = formData.get('nama_lengkap');
            const wa = formData.get('nomor_whatsapp');
            const alamatLengkap = formData.get('alamat_lengkap');
            const desaKecamatan = formData.get('desa_kecamatan');
            const catatan = formData.get('catatan_pesanan');

            return {
                id: `KRM-${Date.now().toString().slice(-8)}`,
                nama,
                wa,
                alamat: [alamatLengkap, desaKecamatan].filter(Boolean).join(', '),
                catatan,
                shipping: {
                    metode: getSelectedShippingMethod(),
                    ongkir,
                },
                items: cart,
                subtotal,
                total,
                customer: {
                    nama,
                    wa,
                    alamat: alamatLengkap,
                    desa_kecamatan: desaKecamatan,
                    catatan,
                },
            };
        }

        function prefillCheckoutForm() {
            if (!shouldPrefillLastOrder()) {
                window.sessionStorage.removeItem(editOrderStorageKey);
                return;
            }

            const lastOrder = readLastOrderFromStorage();

            if (!lastOrder) {
                window.sessionStorage.removeItem(editOrderStorageKey);
                return;
            }

            const customer = lastOrder.customer ?? {};
            const namaLengkapInput = document.getElementById('namaLengkap');
            const nomorWhatsappInput = document.getElementById('nomorWhatsapp');
            const alamatLengkapInput = document.getElementById('alamatLengkap');
            const desaKecamatanInput = document.getElementById('desaKecamatan');
            const catatanPesananInput = document.getElementById('catatanPesanan');
            const regularRadio = document.querySelector('input[name="shipping_method"][value="regular"]');
            const kolektifRadio = document.querySelector('input[name="shipping_method"][value="kolektif"]');

            namaLengkapInput.value = customer.nama ?? lastOrder.nama ?? '';
            nomorWhatsappInput.value = customer.wa ?? lastOrder.wa ?? '';
            alamatLengkapInput.value = customer.alamat ?? '';
            desaKecamatanInput.value = customer.desa_kecamatan ?? '';
            catatanPesananInput.value = customer.catatan ?? lastOrder.catatan ?? '';

            if (lastOrder.shipping?.metode === 'kolektif' && kolektifRadio) {
                kolektifRadio.checked = true;
            } else if (regularRadio) {
                regularRadio.checked = true;
            }

            window.sessionStorage.removeItem(editOrderStorageKey);
        }

        function handleSubmit(event) {
            // Always prevent default first
            event.preventDefault();

            if (!cart.length) {
                submitMessage.textContent = 'Keranjang masih kosong. Tambahkan produk terlebih dahulu.';
                submitMessage.classList.remove('hidden');
                console.warn('Form submit blocked: cart is empty');
                confirmOrderButton.disabled = false;
                confirmOrderButton.classList.remove('cursor-not-allowed', 'opacity-60');
                return;
            }

            try {
                const orderData = buildOrderData();
                console.log('Order data built:', orderData);
                console.log('Cart items to send:', JSON.stringify(orderData.items));

                window.sessionStorage.setItem(lastOrderStorageKey, JSON.stringify(orderData));

                // Verify all form fields are present
                const namaLengkap = document.getElementById('namaLengkap').value;
                const nomorWhatsapp = document.getElementById('nomorWhatsapp').value;
                const alamatLengkap = document.getElementById('alamatLengkap').value;
                const desaKecamatan = document.getElementById('desaKecamatan').value;

                if (!namaLengkap || !nomorWhatsapp || !alamatLengkap || !desaKecamatan) {
                    submitMessage.textContent = 'Semua field data pemesan harus diisi.';
                    submitMessage.classList.remove('hidden');
                    console.error('Form validation failed: required fields missing', {
                        nama: !!namaLengkap,
                        wa: !!nomorWhatsapp,
                        alamat: !!alamatLengkap,
                        desa: !!desaKecamatan,
                    });
                    confirmOrderButton.disabled = false;
                    confirmOrderButton.classList.remove('cursor-not-allowed', 'opacity-60');
                    return;
                }

                // Build JSON payload
                const cartJson = JSON.stringify(orderData.items);

                cartPayloadInput.value = cartJson;
                subtotalInput.value = String(orderData.subtotal);
                shippingCostInput.value = String(orderData.shipping.ongkir);
                totalInput.value = String(orderData.total);

                // Verify fields were set
                console.log('Form fields populated:', {
                    cart_payload_length: cartPayloadInput.value.length,
                    cart_payload_sample: cartPayloadInput.value.substring(0, 100) + '...',
                    subtotal: subtotalInput.value,
                    shipping_cost: shippingCostInput.value,
                    total: totalInput.value,
                });

                // Validate cart_payload is not empty
                if (!cartPayloadInput.value || cartPayloadInput.value.length < 5) {
                    throw new Error('Cart payload empty or too short');
                }

                // Validate it's valid JSON
                try {
                    JSON.parse(cartPayloadInput.value);
                } catch (jsonError) {
                    throw new Error('Cart payload is invalid JSON: ' + jsonError.message);
                }

                confirmOrderButton.disabled = true;
                confirmOrderButton.classList.add('cursor-not-allowed', 'opacity-60');
                submitMessage.textContent = 'Pesanan sedang disimpan ke sistem. Mohon tunggu sebentar...';
                submitMessage.classList.remove('hidden');

                console.log('✅ All validations passed. Submitting form to /checkout/process...');

                // Submit the form
                checkoutForm.submit();

            } catch (error) {
                console.error('❌ Error in handleSubmit:', error.message);
                submitMessage.textContent = 'Terjadi kesalahan: ' + error.message;
                submitMessage.classList.remove('hidden');
                confirmOrderButton.disabled = false;
                confirmOrderButton.classList.remove('cursor-not-allowed', 'opacity-60');
            }
        }

        function initCheckoutPage() {
            cart = readCartFromStorage().map(normalizeCartItem);
            prefillCheckoutForm();
            updateHeaderBadge();
            calculateSubtotal();
            renderCartItems();

            document.querySelectorAll('input[name="shipping_method"]').forEach((radio) => {
                radio.addEventListener('change', updateShippingCost);
            });

            checkoutForm.addEventListener('submit', handleSubmit);
        }

        document.addEventListener('DOMContentLoaded', initCheckoutPage);
    </script>
</body>

</html>