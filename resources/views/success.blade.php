@php
$order = $order ?? session('order');
$orderPayload = [
'id' => data_get($order, 'id'),
'nama' => data_get($order, 'nama'),
'wa' => data_get($order, 'wa'),
'alamat' => data_get($order, 'alamat'),
'total' => (int) data_get($order, 'total', 0),
'catatan' => data_get($order, 'catatan'),
'items' => collect(data_get($order, 'items', []))
->map(fn($item) => [
'qty' => (int) data_get($item, 'qty', 0),
'nama' => data_get($item, 'nama', data_get($item, 'name')),
])
->filter(fn($item) => filled($item['nama']))
->values()
->all(),
];
@endphp
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Pesanan | Teng - Teng Karomah</title>

    {{-- Vite CSS - Includes compiled Tailwind CSS --}}
    @vite('resources/css/app.css')
    </script>

    {{-- Font utama. --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>

<body class="min-h-screen overflow-x-hidden bg-[linear-gradient(180deg,#fffdf6_0%,#ffffff_100%)] font-sans text-slate-900">
    {{-- Payload order untuk Blade dan fallback JS. --}}
    <script id="orderPayload" type="application/json">
        @json($orderPayload)
    </script>

    {{-- Header halaman status. --}}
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
                </span>
                <span class="hidden sm:inline">My Cart</span>
            </a>
        </div>
    </header>

    {{-- Title bar halaman. --}}
    <section class="bg-brand-title">
        <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 sm:py-7 lg:px-8">
            <p class="text-xs font-semibold uppercase tracking-[0.32em] text-brand-dark/70 sm:text-sm">
                Status Pesanan
            </p>
            <h1 class="mt-2 text-2xl font-bold text-brand-dark sm:text-4xl lg:text-5xl">
                Status Pesanan
            </h1>
        </div>
    </section>

    <main class="py-8 sm:py-10 lg:py-12">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
            {{-- Pesan sukses utama. --}}
            <section class="text-center">
                <div class="mx-auto flex h-[72px] w-[72px] items-center justify-center rounded-full bg-brand-gold/20 text-brand-dark">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-9 w-9" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path d="m9 12 2 2 4-4"></path>
                        <circle cx="12" cy="12" r="9"></circle>
                    </svg>
                </div>
                <h2 class="mt-6 text-3xl font-bold text-brand-dark sm:text-4xl">
                    Pesanan Berhasil Dicatat!
                </h2>
                <p class="mx-auto mt-4 max-w-3xl text-sm leading-8 text-slate-600 sm:text-base">
                    Terima kasih, Kak! Pesananmu sudah masuk ke sistem. Langkah terakhir, silakan kirim rekap ke WhatsApp kami agar pesanan segera diproses oleh Mitra Desa.
                </p>
            </section>

            {{-- Ringkasan pesanan dinamis dari Blade/session. --}}
            <section class="mt-10 rounded-[32px] border border-gray-300 bg-white p-5 shadow-soft sm:p-7 lg:p-8">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="text-sm font-semibold uppercase tracking-[0.28em] text-brand-gold">Ringkasan</p>
                        <h3 class="mt-3 text-2xl font-bold text-brand-dark">Detail Pesanan Anda</h3>
                    </div>
                    <p id="orderSourceNotice" class="text-sm text-slate-500"></p>
                </div>

                <div class="mt-8 grid gap-5 md:grid-cols-2">
                    <div class="space-y-2 rounded-[24px] bg-brand-cream px-5 py-4">
                        <p class="text-xs font-semibold uppercase tracking-[0.24em] text-slate-500">ID Pesanan</p>
                        <p id="orderIdValue" class="text-base font-semibold text-brand-dark">
                            {{ $orderPayload['id'] ?? '-' }}
                        </p>
                    </div>

                    <div class="space-y-2 rounded-[24px] bg-brand-cream px-5 py-4">
                        <p class="text-xs font-semibold uppercase tracking-[0.24em] text-slate-500">Nama Lengkap</p>
                        <p id="orderNameValue" class="text-base font-semibold text-brand-dark">
                            {{ $orderPayload['nama'] ?? '-' }}
                        </p>
                    </div>

                    <div class="space-y-2 rounded-[24px] bg-brand-cream px-5 py-4">
                        <p class="text-xs font-semibold uppercase tracking-[0.24em] text-slate-500">Nomor WhatsApp</p>
                        <p id="orderWaValue" class="text-base font-semibold text-brand-dark">
                            {{ $orderPayload['wa'] ?? '-' }}
                        </p>
                    </div>

                    <div class="space-y-2 rounded-[24px] bg-brand-cream px-5 py-4">
                        <p class="text-xs font-semibold uppercase tracking-[0.24em] text-slate-500">Total</p>
                        <p id="orderTotalValue" class="text-base font-semibold text-brand-dark">
                            Rp {{ number_format($orderPayload['total'] ?? 0, 0, ',', '.') }}
                        </p>
                    </div>

                    <div class="space-y-2 rounded-[24px] bg-brand-cream px-5 py-4 md:col-span-2">
                        <p class="text-xs font-semibold uppercase tracking-[0.24em] text-slate-500">Alamat</p>
                        <p id="orderAddressValue" class="text-base leading-8 text-brand-dark">
                            {{ $orderPayload['alamat'] ?? '-' }}
                        </p>
                    </div>

                    <div class="space-y-2 rounded-[24px] bg-brand-cream px-5 py-4 md:col-span-2">
                        <p class="text-xs font-semibold uppercase tracking-[0.24em] text-slate-500">Item Pesanan</p>
                        <ul id="orderItemsList" class="space-y-2 text-base text-brand-dark">
                            @forelse ($orderPayload['items'] as $item)
                            <li>
                                - {{ data_get($item, 'qty', 0) }}x {{ data_get($item, 'nama', '-') }}
                            </li>
                            @empty
                            <li class="text-slate-500">Belum ada item pesanan.</li>
                            @endforelse
                        </ul>
                    </div>

                    <div class="space-y-2 rounded-[24px] bg-brand-cream px-5 py-4 md:col-span-2">
                        <p class="text-xs font-semibold uppercase tracking-[0.24em] text-slate-500">Catatan</p>
                        <p id="orderNoteValue" class="text-base leading-8 text-brand-dark">
                            {{ $orderPayload['catatan'] ?? '-' }}
                        </p>
                    </div>
                </div>

                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    <a href="{{ route('katalog') }}" id="backToHomeButton"
                        class="inline-flex min-h-[52px] w-full items-center justify-center rounded-full bg-brand-gold px-6 py-3 text-sm font-bold text-brand-dark transition-all duration-300 hover:-translate-y-0.5 hover:bg-[#ffc535] hover:shadow-lg">
                        Kembali ke Beranda
                    </a>
                    <a href="{{ route('checkout') }}" id="backToCheckoutButton"
                        class="inline-flex min-h-[52px] w-full items-center justify-center rounded-full border border-brand-dark/10 bg-brand-cream px-6 py-3 text-sm font-bold text-brand-dark transition-all duration-300 hover:-translate-y-0.5 hover:border-brand-gold hover:bg-brand-gold/20">
                        Ubah Data Diri
                    </a>
                    <button type="button" id="sendWhatsAppButton"
                        class="inline-flex min-h-[52px] w-full items-center justify-center rounded-full bg-brand-gold px-6 py-3 text-sm font-bold text-brand-dark transition-all duration-300 hover:-translate-y-0.5 hover:bg-[#ffc535] hover:shadow-lg">
                        Kirim Ke WhatsApp
                    </button>
                </div>

                <p id="statusHelpText" class="mt-4 text-sm leading-7 text-slate-500">
                    Anda bisa kembali ke checkout untuk mengubah data diri. Keranjang akan tetap tersimpan sampai tombol WhatsApp digunakan.
                </p>
            </section>
        </div>
    </main>

    <script>
        // Fallback order client-side agar flow checkout saat ini tetap langsung bisa dipakai.
        (() => {
            const whatsappNumber = '6282320303346';
            const sessionOrderKey = 'karomah-last-order';
            const orderSuccessKey = 'karomah-order-success';
            const editOrderKey = 'karomah-edit-order';
            const cartStorageKeys = ['karomah-cart', 'cart'];
            const payloadElement = document.getElementById('orderPayload');
            const orderSourceNotice = document.getElementById('orderSourceNotice');
            const orderIdValue = document.getElementById('orderIdValue');
            const orderNameValue = document.getElementById('orderNameValue');
            const orderWaValue = document.getElementById('orderWaValue');
            const orderAddressValue = document.getElementById('orderAddressValue');
            const orderTotalValue = document.getElementById('orderTotalValue');
            const orderNoteValue = document.getElementById('orderNoteValue');
            const orderItemsList = document.getElementById('orderItemsList');
            const sendWhatsAppButton = document.getElementById('sendWhatsAppButton');
            const statusHelpText = document.getElementById('statusHelpText');
            const backToHomeButton = document.getElementById('backToHomeButton');
            const backToCheckoutButton = document.getElementById('backToCheckoutButton');

            const formatRupiah = (value) => new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0,
            }).format(Number(value) || 0);

            const safeText = (value, fallback = '-') => {
                return value && String(value).trim() !== '' ? String(value).trim() : fallback;
            };

            const normalizeOrder = (rawOrder) => {
                if (!rawOrder || typeof rawOrder !== 'object') {
                    return null;
                }

                const items = Array.isArray(rawOrder.items) ?
                    rawOrder.items
                    .map((item) => ({
                        qty: Number(item.qty || 0),
                        nama: item.nama || item.name || '',
                    }))
                    .filter((item) => item.nama) : [];

                return {
                    id: rawOrder.id ?? '',
                    nama: rawOrder.nama ?? rawOrder.customer?.nama ?? '',
                    wa: rawOrder.wa ?? rawOrder.customer?.wa ?? '',
                    alamat: rawOrder.alamat ?? [rawOrder.customer?.alamat, rawOrder.customer?.desa_kecamatan].filter(Boolean).join(', '),
                    total: Number(rawOrder.total || 0),
                    catatan: rawOrder.catatan ?? rawOrder.customer?.catatan ?? '',
                    items,
                };
            };

            const hasMeaningfulOrder = (order) => {
                return Boolean(order && (order.id || order.nama || order.wa || order.items?.length));
            };

            const readBladeOrder = () => {
                try {
                    return normalizeOrder(JSON.parse(payloadElement?.textContent || '{}'));
                } catch (error) {
                    return null;
                }
            };

            const readSessionOrder = () => {
                try {
                    return normalizeOrder(JSON.parse(window.sessionStorage.getItem(sessionOrderKey) || 'null'));
                } catch (error) {
                    return null;
                }
            };

            const clearCartStorage = () => {
                cartStorageKeys.forEach((key) => {
                    window.localStorage.removeItem(key);
                });
                window.dispatchEvent(new CustomEvent('karomah-cart-updated'));
            };

            const renderOrderItems = (items) => {
                orderItemsList.innerHTML = '';

                if (!items.length) {
                    orderItemsList.innerHTML = '<li class="text-slate-500">Belum ada item pesanan.</li>';
                    return;
                }

                items.forEach((item) => {
                    const listItem = document.createElement('li');
                    listItem.textContent = `- ${item.qty}x ${item.nama}`;
                    orderItemsList.appendChild(listItem);
                });
            };

            const renderOrder = (order, source) => {
                orderIdValue.textContent = safeText(order?.id);
                orderNameValue.textContent = safeText(order?.nama);
                orderWaValue.textContent = safeText(order?.wa);
                orderAddressValue.textContent = safeText(order?.alamat);
                orderTotalValue.textContent = formatRupiah(order?.total || 0);
                orderNoteValue.textContent = safeText(order?.catatan, 'Tidak ada catatan.');
                renderOrderItems(order?.items || []);
                orderSourceNotice.textContent = source;
            };

            const buildWhatsAppMessage = (order) => {
                const itemsText = order.items.length ?
                    order.items.map((item) => `- ${item.qty}x ${item.nama}`).join('\n') :
                    '- Belum ada item pesanan';

                return `Halo Admin Teng-Teng Karomah,

Saya ingin konfirmasi pesanan:

ID: ${safeText(order.id)}
Nama: ${safeText(order.nama)}
No WA: ${safeText(order.wa)}

Alamat:
${safeText(order.alamat)}

Pesanan:
${itemsText}

Total: ${formatRupiah(order.total)}

Catatan:
${safeText(order.catatan, 'Tidak ada catatan.')}

Terima kasih.`;
            };

            const bladeOrder = readBladeOrder();
            const sessionOrder = readSessionOrder();
            const activeOrder = hasMeaningfulOrder(bladeOrder) ? bladeOrder : sessionOrder;

            if (activeOrder) {
                renderOrder(
                    activeOrder,
                    hasMeaningfulOrder(bladeOrder) ?
                    'Data ditampilkan dari Laravel session/controller.' :
                    'Data ditampilkan dari checkout terakhir di browser ini.',
                );
            } else {
                renderOrder(null, 'Data pesanan belum tersedia. Hubungkan halaman ini ke session/controller Laravel untuk hasil penuh.');
            }

            sendWhatsAppButton.addEventListener('click', () => {
                const orderForWhatsapp = activeOrder || {
                    id: '',
                    nama: '',
                    wa: '',
                    alamat: '',
                    total: 0,
                    catatan: '',
                    items: [],
                };
                const encodedMessage = encodeURIComponent(buildWhatsAppMessage(orderForWhatsapp));
                clearCartStorage();
                window.sessionStorage.removeItem(editOrderKey);
                window.sessionStorage.setItem(orderSuccessKey, JSON.stringify({
                    message: `Pesanan ${safeText(orderForWhatsapp.nama, 'Anda')} sudah siap dikirim ke WhatsApp admin. Keranjang berhasil dikosongkan.`,
                }));
                sendWhatsAppButton.disabled = true;
                sendWhatsAppButton.classList.add('cursor-not-allowed', 'opacity-60');
                statusHelpText.textContent = 'Pesanan sudah diteruskan ke WhatsApp. Keranjang kini dikosongkan, dan saat kembali ke beranda badge My Cart akan hilang.';
                backToHomeButton.textContent = 'Kembali ke Beranda';
                window.open(`https://wa.me/${whatsappNumber}?text=${encodedMessage}`, '_blank');
            });

            backToHomeButton.addEventListener('click', () => {
                window.sessionStorage.removeItem(editOrderKey);
            });

            backToCheckoutButton.addEventListener('click', () => {
                window.sessionStorage.setItem(editOrderKey, '1');
            });
        })();
    </script>
</body>

</html>