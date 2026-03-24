@extends('layouts.store')

@section('content')
    {{-- Section detail produk utama. --}}
    <section class="bg-[#D4A017] py-8 sm:py-10 lg:py-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <a href="{{ route('katalog.produk') }}"
                class="inline-flex items-center gap-2 rounded-full border border-white/50 bg-white/12 px-4 py-2 text-sm font-semibold text-white transition-all duration-300 hover:-translate-y-0.5 hover:bg-white/18">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path d="m15 18-6-6 6-6"></path>
                </svg>
                Kembali ke Katalog
            </a>

            <div id="productDetail" class="mt-6 overflow-hidden rounded-[32px] bg-white shadow-[0_24px_60px_rgba(26,36,33,0.16)]"
                data-product-id="{{ $product['id'] }}"
                data-product-slug="{{ $product['slug'] }}"
                data-product-name="{{ $product['name'] }}"
                data-product-price="{{ $product['price'] }}"
                data-product-image="{{ $product['image'] }}"
                data-product-description="{{ $product['description'] }}">
                <div class="grid gap-0 lg:grid-cols-[minmax(0,0.95fr)_minmax(0,1.05fr)]">
                    {{-- Area gallery produk. --}}
                    <div class="bg-brand-cream/80 p-5 sm:p-7 lg:p-9">
                        <div class="overflow-hidden rounded-[28px] bg-white shadow-sm">
                            <img id="mainProductImage" src="{{ $galleryImages[0] }}" alt="{{ $product['name'] }}"
                                class="h-[280px] w-full object-cover sm:h-[360px] lg:h-[430px]">
                        </div>

                        <div class="mt-4 grid grid-cols-3 gap-3 sm:mt-5">
                            @foreach ($galleryImages as $image)
                                <button type="button" data-thumbnail="{{ $image }}"
                                    class="product-thumbnail overflow-hidden rounded-[20px] border border-transparent bg-white shadow-sm transition-all duration-300 hover:-translate-y-0.5 hover:border-brand-gold {{ $loop->first ? 'ring-2 ring-brand-gold' : '' }}">
                                    <img src="{{ $image }}" alt="{{ $product['name'] }} thumbnail {{ $loop->iteration }}"
                                        class="h-24 w-full object-cover sm:h-28">
                                </button>
                            @endforeach
                        </div>
                    </div>

                    {{-- Area informasi dan aksi produk. --}}
                    <div class="p-5 sm:p-7 lg:p-9">
                        <p class="text-sm font-semibold uppercase tracking-[0.32em] text-brand-gold">
                            {{ str_replace('-', ' ', $product['category']) }}
                        </p>
                        <h1 class="mt-3 text-3xl font-bold text-brand-dark sm:text-4xl">
                            {{ $product['name'] }}
                        </h1>

                        <div class="mt-4 flex flex-wrap items-center gap-3 text-sm text-slate-600">
                            <div class="inline-flex items-center gap-2 rounded-full bg-brand-cream px-3 py-1.5 font-medium text-brand-dark">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 fill-brand-gold text-brand-gold" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path d="m12 2.5 2.95 5.98 6.6.96-4.77 4.65 1.13 6.57L12 17.56 6.1 20.66l1.13-6.57L2.46 9.44l6.6-.96L12 2.5Z"></path>
                                </svg>
                                4.8/5
                            </div>
                            <span
                                class="inline-flex rounded-full px-3 py-1.5 font-medium {{ $product['status'] === 'ready' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                {{ $product['status_label'] }}
                            </span>
                        </div>

                        <p class="mt-6 text-3xl font-bold text-brand-gold sm:text-4xl">
                            Rp {{ number_format($product['price'], 0, ',', '.') }}
                        </p>

                        <div class="mt-8 grid gap-5 sm:grid-cols-[minmax(0,0.9fr)_minmax(0,1.1fr)]">
                            <div class="space-y-2">
                                <label for="productStatus" class="text-sm font-semibold text-brand-dark">
                                    Status Produk
                                </label>
                                <select id="productStatus"
                                    class="h-12 w-full rounded-2xl border border-slate-200 bg-white px-4 text-sm font-medium text-brand-dark outline-none transition-all duration-300 focus:border-brand-gold focus:ring-2 focus:ring-brand-gold/30">
                                    <option value="pre-order" @selected($product['status'] === 'pre-order')>Pre Order</option>
                                    <option value="ready" @selected($product['status'] === 'ready')>Ready</option>
                                </select>
                            </div>

                            <div class="space-y-2">
                                <label for="quantityInput" class="text-sm font-semibold text-brand-dark">
                                    Jumlah Pesanan
                                </label>
                                <div class="flex h-12 items-center rounded-2xl border border-slate-200 bg-white p-1 shadow-sm">
                                    <button type="button" id="decreaseQty"
                                        class="inline-flex h-10 w-10 items-center justify-center rounded-xl text-lg font-semibold text-brand-dark transition-colors duration-300 hover:bg-brand-cream">
                                        -
                                    </button>
                                    <input id="quantityInput" type="number" min="1" value="1"
                                        class="h-full w-full border-0 bg-transparent text-center text-base font-semibold text-brand-dark outline-none [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none">
                                    <button type="button" id="increaseQty"
                                        class="inline-flex h-10 w-10 items-center justify-center rounded-xl text-lg font-semibold text-brand-dark transition-colors duration-300 hover:bg-brand-cream">
                                        +
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="mt-8">
                            <h2 class="text-sm font-semibold uppercase tracking-[0.26em] text-brand-muted">
                                Deskripsi
                            </h2>
                            <p class="mt-3 text-base leading-8 text-slate-600">
                                {{ $product['description'] }}
                            </p>
                        </div>

                        <button type="button" id="addToCartButton"
                            class="mt-8 inline-flex min-h-12 w-full items-center justify-center gap-2 rounded-full bg-brand-gold px-6 py-3 text-sm font-semibold text-brand-dark transition-all duration-300 hover:-translate-y-0.5 hover:bg-[#ffc535] hover:shadow-lg">
                            Tambah Ke Keranjang
                        </button>

                        <p id="cartMessage" class="mt-3 hidden text-sm font-medium text-emerald-700"></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Section produk terkait. --}}
    <section class="bg-white py-14 sm:py-16 lg:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.32em] text-brand-gold">Rekomendasi</p>
                    <h2 class="mt-3 text-3xl font-bold text-brand-dark">Produk Terkait</h2>
                </div>
                <p class="max-w-2xl text-sm leading-7 text-slate-600">
                    Pilihan lain dengan karakter rasa yang masih sejalan dengan produk yang sedang Anda lihat.
                </p>
            </div>

            <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($relatedProducts as $relatedProduct)
                    <a href="{{ route('produk.detail', $relatedProduct['slug']) }}"
                        class="group overflow-hidden rounded-[24px] bg-brand-cream shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-xl">
                        <img src="{{ $relatedProduct['image'] }}" alt="{{ $relatedProduct['name'] }}"
                            class="h-52 w-full object-cover transition-transform duration-500 group-hover:scale-105">
                    </a>
                @endforeach
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        // Interaksi detail produk: gallery, quantity selector, dan keranjang lokal.
        (() => {
            const cartKey = 'karomah-cart';
            const productElement = document.getElementById('productDetail');
            const product = {
                id: productElement?.dataset.productId ?? '',
                slug: productElement?.dataset.productSlug ?? '',
                nama: productElement?.dataset.productName ?? '',
                harga: Number(productElement?.dataset.productPrice ?? 0),
                gambar: productElement?.dataset.productImage ?? '',
                deskripsi: productElement?.dataset.productDescription ?? '',
            };

            const quantityInput = document.getElementById('quantityInput');
            const decreaseQtyButton = document.getElementById('decreaseQty');
            const increaseQtyButton = document.getElementById('increaseQty');
            const addToCartButton = document.getElementById('addToCartButton');
            const cartMessage = document.getElementById('cartMessage');
            const mainProductImage = document.getElementById('mainProductImage');
            const thumbnailButtons = Array.from(document.querySelectorAll('.product-thumbnail'));

            const readCart = () => {
                const fallbackRawValue = window.localStorage.getItem(cartKey) ?? '[]';

                try {
                    if (window.karomahCart?.read) {
                        return window.karomahCart.read();
                    }

                    const parsed = JSON.parse(fallbackRawValue);
                    return Array.isArray(parsed) ? parsed : [];
                } catch (error) {
                    return [];
                }
            };

            const saveCart = (cart) => {
                if (window.karomahCart?.write) {
                    window.karomahCart.write(cart);
                    return;
                }

                window.localStorage.setItem(cartKey, JSON.stringify(cart));
                window.localStorage.setItem('cart', JSON.stringify(cart));
                window.karomahUpdateCartBadges?.();
                window.dispatchEvent(new CustomEvent('karomah-cart-updated'));
            };

            const sanitizeQty = (value) => {
                const numericValue = Number.parseInt(String(value), 10);
                return Number.isNaN(numericValue) || numericValue < 1 ? 1 : numericValue;
            };

            const setQty = (value) => {
                quantityInput.value = sanitizeQty(value);
            };

            const addToCart = () => {
                const qty = sanitizeQty(quantityInput.value);
                const cart = readCart();
                const existingProduct = cart.find((item) => String(item.id) === String(product.id));

                if (existingProduct) {
                    existingProduct.qty += qty;
                } else {
                    cart.push({
                        id: product.id,
                        slug: product.slug,
                        nama: product.nama,
                        harga: product.harga,
                        gambar: product.gambar,
                        qty,
                    });
                }

                saveCart(cart);
                setQty(1);
                cartMessage.textContent = `${product.nama} ditambahkan ke keranjang.`;
                cartMessage.classList.remove('hidden');
            };

            decreaseQtyButton.addEventListener('click', () => {
                setQty(sanitizeQty(quantityInput.value) - 1);
            });

            increaseQtyButton.addEventListener('click', () => {
                setQty(sanitizeQty(quantityInput.value) + 1);
            });

            quantityInput.addEventListener('input', () => {
                if (quantityInput.value.trim() === '') {
                    return;
                }

                setQty(quantityInput.value);
            });

            quantityInput.addEventListener('blur', () => {
                setQty(quantityInput.value);
            });

            addToCartButton.addEventListener('click', addToCart);

            thumbnailButtons.forEach((button) => {
                button.addEventListener('click', () => {
                    mainProductImage.src = button.dataset.thumbnail;
                    thumbnailButtons.forEach((item) => item.classList.remove('ring-2', 'ring-brand-gold'));
                    button.classList.add('ring-2', 'ring-brand-gold');
                });
            });
        })();
    </script>
@endpush
