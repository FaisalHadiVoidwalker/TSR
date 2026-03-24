<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $pageTitle ?? 'Teng - Teng Karomah' }}</title>
    @vite(['resources/css/app.css'])
</head>

<body class="antialiased">
    @include('partials.store-header', ['activePage' => $activePage ?? ''])

    <main>
        @yield('content')
    </main>

    @include('partials.store-footer')

    <script>
        // Sinkronisasi badge keranjang untuk semua halaman Blade toko.
        (() => {
            const cartKeys = ['karomah-cart', 'cart'];

            const readCart = () => {
                for (const key of cartKeys) {
                    try {
                        const rawValue = window.localStorage.getItem(key);

                        if (!rawValue) {
                            continue;
                        }

                        const parsed = JSON.parse(rawValue);

                        if (Array.isArray(parsed)) {
                            return parsed;
                        }
                    } catch (error) {
                        // Lanjutkan ke key berikutnya jika value rusak.
                    }
                }

                return [];
            };

            const writeCart = (cart) => {
                const serializedCart = JSON.stringify(cart);
                cartKeys.forEach((key) => {
                    window.localStorage.setItem(key, serializedCart);
                });
                updateCartBadges();
                window.dispatchEvent(new CustomEvent('karomah-cart-updated'));
            };

            const clearCart = () => {
                cartKeys.forEach((key) => {
                    window.localStorage.removeItem(key);
                });
                updateCartBadges();
                window.dispatchEvent(new CustomEvent('karomah-cart-updated'));
            };

            const updateCartBadges = () => {
                const totalQty = readCart().reduce((sum, item) => sum + Number(item.qty || 0), 0);

                document.querySelectorAll('[data-cart-badge]').forEach((badge) => {
                    badge.textContent = totalQty;
                    badge.classList.toggle('hidden', totalQty < 1);
                });
            };

            updateCartBadges();
            window.addEventListener('storage', updateCartBadges);
            window.addEventListener('karomah-cart-updated', updateCartBadges);
            window.karomahUpdateCartBadges = updateCartBadges;
            window.karomahCart = {
                read: readCart,
                write: writeCart,
                clear: clearCart,
                updateBadges: updateCartBadges,
            };
        })();
    </script>
    @stack('scripts')
</body>

</html>
