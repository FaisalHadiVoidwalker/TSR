@php
$pageTitle = 'Tentang Karomah';
$activePage = 'tentang';
$ownerImage = asset('img/Tentang Kami(6).jpg');
$storyImages = [
[
'image' => asset('img/Tentang Kami(2).jpg'),
'title' => 'Proses masak higienis',
],
[
'image' => asset('img/Tentang Kami(1).jpg'),
'title' => 'Adonan tradisional',
],
[
'image' => asset('img/Tentang Kami(8).jpg'),
'title' => 'Produksi harian keluarga',
],
[
'image' => asset('img/Tentang Kami(4).jpg'),
'title' => 'Persiapan distribusi kolektif',
],
[
'image' => asset('img/Tentang Kami(9).jpg'),
'title' => 'Bahan baku alami',
],
[
'image' => asset('img/Tentang Kami(10).jpg'),
'title' => 'Izin usaha terverifikasi',
],
];
$productShowcase = [
[
'image' => asset('img/tengteng-ori-pcs.jpg'),
'title' => 'Teng-Teng Original Pack',
'caption' => 'Kemasan praktis untuk camilan harian yang ringan dibawa.',
],
[
'image' => asset('img/Teng-Teng Bal (2).jpg'),
'title' => 'Teng-Teng Original Bal',
'caption' => 'Pilihan grosir favorit untuk reseller dan distribusi kolektif.',
],
[
'image' => asset('img/brondong-jagung-manis.jpg'),
'title' => 'Brondong Jagung Manis',
'caption' => 'Rasa manis gurih dengan tekstur renyah yang tetap hangat tradisional.',
],
[
'image' => asset('img/hero-product.png'),
'title' => 'Paket Favorit Karomah',
'caption' => 'Kombinasi produk unggulan untuk pesanan keluarga dan acara bersama.',
],
];
@endphp

@extends('layouts.store')

@section('content')
{{-- Hero / Intro Section --}}
<section class="bg-[#FFFDE7] py-12 sm:py-14 lg:py-[4.5rem]">
    <div class="mx-auto grid max-w-7xl gap-8 px-4 sm:px-6 lg:grid-cols-[minmax(0,0.92fr)_minmax(0,1.08fr)] lg:px-8 lg:gap-12">
        <div class="flex items-center justify-center">
            <div class="relative">
                <div class="absolute inset-4 rounded-full bg-brand-gold/25 blur-3xl sm:inset-6"></div>
                <div
                    class="relative flex h-[260px] w-[260px] items-center justify-center overflow-hidden rounded-full border-[10px] border-white bg-white shadow-[0_28px_70px_rgba(26,36,33,0.16)] sm:h-[340px] sm:w-[340px] lg:h-[420px] lg:w-[420px]">
                    <img src="{{ $ownerImage }}" alt="Pemilik Teng-teng Karomah"
                        class="h-full w-full object-cover object-center">
                </div>
            </div>
        </div>

        <div class="flex flex-col justify-center">
            <p class="text-sm font-semibold uppercase tracking-[0.34em] text-brand-gold">Tentang Karomah</p>
            <h1 class="mt-4 text-4xl font-bold leading-tight text-brand-dark sm:text-5xl lg:text-6xl">
                Dedikasi Cita Rasa dari Malausma
            </h1>
            <p class="mt-6 max-w-2xl text-base leading-8 text-slate-600">
                Teng-teng Karomah tumbuh sebagai pilar ekonomi keluarga di Dusun Malausma Kidul,
                Majalengka. Di bawah dedikasi Bapak Kusnadi, usaha ini berkembang dari proses
                rumahan yang tekun menjadi dapur produksi yang mampu melayani hingga 100 bal
                per hari, tanpa kehilangan sentuhan rasa tradisional yang hangat dan akrab.
            </p>

            <div class="mt-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                <div class="rounded-[24px] border border-brand-gold/20 bg-white px-5 py-5 shadow-sm">
                    <p class="text-3xl font-bold text-brand-dark">6+</p>
                    <p class="mt-2 text-sm font-semibold text-brand-dark">Tahun Menjaga Rasa</p>
                    <p class="mt-2 text-sm leading-6 text-slate-500">Resep dan proses terus diasah dengan konsisten.</p>
                </div>
                <div class="rounded-[24px] border border-brand-gold/20 bg-white px-5 py-5 shadow-sm">
                    <p class="text-3xl font-bold text-brand-dark">2-3</p>
                    <p class="mt-2 text-sm font-semibold text-brand-dark">Karyawan Lokal</p>
                    <p class="mt-2 text-sm leading-6 text-slate-500">Usaha keluarga yang ikut menghidupkan warga sekitar.</p>
                </div>
                <div class="rounded-[24px] border border-brand-gold/20 bg-white px-5 py-5 shadow-sm sm:col-span-2 xl:col-span-1">
                    <p class="text-3xl font-bold text-brand-dark">100</p>
                    <p class="mt-2 text-sm font-semibold text-brand-dark">Bal Per Hari</p>
                    <p class="mt-2 text-sm leading-6 text-slate-500">Kapasitas yang siap melayani reseller dan distribusi kolektif.</p>
                </div>
            </div>

            <div class="mt-8 rounded-[28px] border border-brand-dark/8 bg-white px-6 py-5 shadow-sm">
                <p class="text-sm font-semibold uppercase tracking-[0.28em] text-brand-gold">Usaha Keluarga</p>
                <p class="mt-3 text-sm leading-7 text-slate-600">
                    Lebih dari sekadar memproduksi camilan, Karomah menjaga kesinambungan usaha
                    lokal keluarga dengan kualitas yang tetap dipercaya dari hari ke hari.
                </p>
            </div>
        </div>
    </div>
</section>

{{-- Showcase Produk Section --}}
<section class="bg-[#FFFDE7] py-14 sm:py-16 lg:py-[4.5rem]">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div class="max-w-3xl">
                <p class="text-sm font-semibold uppercase tracking-[0.32em] text-brand-gold">Produk Karomah</p>
                <h2 class="mt-4 text-3xl font-bold text-brand-dark sm:text-4xl">
                    Beberapa produk yang lahir dari dapur Malausma
                </h2>
            </div>
            <p class="max-w-xl text-sm leading-7 text-slate-600">
                Selain menjaga cerita usaha keluarga, kami juga ingin menampilkan ragam produk
                yang paling dekat dengan pelanggan, mulai dari kemasan harian hingga paket favorit.
            </p>
        </div>

        <div class="mt-10 grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ($productShowcase as $product)
            <article
                class="group overflow-hidden rounded-[28px] border border-brand-gold/15 bg-[#FFFDE7] shadow-[0_18px_42px_rgba(26,36,33,0.08)] transition-transform duration-300 hover:-translate-y-1">
                <div class="overflow-hidden rounded-b-[24px] rounded-t-[28px] bg-white p-3">
                    <img src="{{ $product['image'] }}" alt="{{ $product['title'] }}"
                        class="h-56 w-full rounded-[22px] object-cover transition-transform duration-500 group-hover:scale-105">
                </div>
                <div class="px-5 pb-6 pt-4">
                    <h3 class="text-lg font-semibold text-brand-dark">{{ $product['title'] }}</h3>
                    <p class="mt-2 text-sm leading-7 text-slate-600">{{ $product['caption'] }}</p>
                </div>
            </article>
            @endforeach
        </div>
    </div>
</section>

{{-- Sejarah & Visi Section --}}
<section class="bg-white py-14 sm:py-16 lg:py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-3xl text-center">
            <p class="text-sm font-semibold uppercase tracking-[0.32em] text-brand-gold">Perjalanan Usaha</p>
            <h2 class="mt-4 text-3xl font-bold text-brand-dark sm:text-4xl">
                Dari dapur lokal menuju jaringan reseller lintas daerah
            </h2>
        </div>

        <div class="mt-10 grid gap-6 lg:grid-cols-2">
            <div class="rounded-[28px] bg-[#FFFDE7] px-6 py-7 shadow-sm">
                <p class="text-base leading-8 text-slate-600">
                    Selama lebih dari enam tahun, Teng-teng Karomah berkembang secara bertahap
                    dengan fondasi yang sederhana: rasa yang jujur, proses yang tekun, dan
                    komitmen menjaga kepercayaan pelanggan. Dari rumah produksi di Malausma
                    Kidul, usaha ini mampu memenuhi permintaan harian dengan irama kerja yang
                    rapi dan konsisten.
                </p>
            </div>
            <div class="rounded-[28px] bg-[#FFFDE7] px-6 py-7 shadow-sm">
                <p class="text-base leading-8 text-slate-600">
                    Karomah kini menjangkau reseller hingga Indramayu dan Brebes, didukung
                    sistem distribusi kolektif yang efisien untuk menekan ongkir dan mempercepat
                    arus pengiriman. Visi kami sederhana: menghadirkan camilan tradisional yang
                    bisa tumbuh bersama pasar modern, tanpa kehilangan karakter desa yang hangat.
                </p>
            </div>
        </div>
    </div>
</section>

{{-- Keunggulan Section --}}
<section class="bg-[#FFFDE7] py-14 sm:py-16 lg:py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <p class="text-sm font-semibold uppercase tracking-[0.32em] text-brand-gold">Keunggulan</p>
            <h2 class="mt-4 text-3xl font-bold text-brand-dark sm:text-4xl">
                Nilai yang dijaga dalam setiap proses produksi
            </h2>
        </div>

        <div class="mt-10 grid gap-5 md:grid-cols-2 xl:grid-cols-3">
            <article class="rounded-[28px] bg-white px-6 py-7 shadow-[0_20px_45px_rgba(26,36,33,0.08)]">
                <div class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-brand-gold/20 text-brand-dark">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path d="M12 3v18"></path>
                        <path d="M5 8c0-3.5 3-5 7-5s7 1.5 7 5c0 3-2 4.5-7 6-5 1.5-7 3-7 6 0 3.5 3 5 7 5s7-1.5 7-5"></path>
                    </svg>
                </div>
                <h3 class="mt-5 text-xl font-semibold text-brand-dark">Bahan Alami & Tanpa Pengawet</h3>
                <p class="mt-3 text-sm leading-7 text-slate-600">
                    Camilan diproses dengan pendekatan rumahan yang menjaga rasa alami, tanpa
                    tambahan pengawet yang tidak perlu.
                </p>
            </article>

            <article class="rounded-[28px] bg-white px-6 py-7 shadow-[0_20px_45px_rgba(26,36,33,0.08)]">
                <div class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-brand-gold/20 text-brand-dark">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path d="M12 6v6l4 2"></path>
                        <circle cx="12" cy="12" r="9"></circle>
                    </svg>
                </div>
                <h3 class="mt-5 text-xl font-semibold text-brand-dark">Resep Warisan 6 Tahun</h3>
                <p class="mt-3 text-sm leading-7 text-slate-600">
                    Waktu mengajarkan konsistensi. Resep dan teknik produksinya terus diwariskan
                    sambil menyesuaikan kebutuhan pelanggan.
                </p>
            </article>

            <article class="rounded-[28px] bg-white px-6 py-7 shadow-[0_20px_45px_rgba(26,36,33,0.08)]">
                <div class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-brand-gold/20 text-brand-dark">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                        <circle cx="10" cy="7" r="4"></circle>
                        <path d="M20 8v6"></path>
                        <path d="M23 11h-6"></path>
                    </svg>
                </div>
                <h3 class="mt-5 text-xl font-semibold text-brand-dark">Pemberdayaan Warga Lokal</h3>
                <p class="mt-3 text-sm leading-7 text-slate-600">
                    Produksi dibantu 2-3 karyawan lokal sehingga pertumbuhan usaha juga ikut
                    membuka ruang kerja yang dekat dengan lingkungan sekitar.
                </p>
            </article>
        </div>
    </div>
</section>

{{-- Gallery Produksi --}}
<section class="bg-white py-14 sm:py-16 lg:py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div class="max-w-3xl">
                <p class="text-sm font-semibold uppercase tracking-[0.32em] text-brand-gold">Galeri Produksi</p>
                <h2 class="mt-4 text-3xl font-bold text-brand-dark sm:text-4xl">
                    Cerita proses yang higienis, tradisional, dan penuh ketelatenan
                </h2>
            </div>
            <p class="max-w-xl text-sm leading-7 text-slate-600">
                Setiap tahap dikerjakan dengan ritme yang teratur, mulai dari pengolahan bahan,
                peracikan adonan tradisional, hingga penataan produk sebelum dikirim.
            </p>
        </div>

        <p class="mt-6 text-sm text-slate-500">
            Klik foto untuk melihat tampilan yang lebih besar.
        </p>

        <div class="mt-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ($storyImages as $story)
            <button type="button"
                class="group overflow-hidden rounded-[28px] bg-[#FFFDE7] text-left shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-brand-gold/40"
                data-gallery-trigger
                data-gallery-src="{{ $story['image'] }}"
                data-gallery-title="{{ $story['title'] }}">
                <img src="{{ $story['image'] }}" alt="{{ $story['title'] }}"
                    class="h-64 w-full object-cover transition-transform duration-500 group-hover:scale-105 sm:h-72">
                <div class="flex items-center justify-between gap-3 px-5 py-4">
                    <p class="text-sm font-semibold text-brand-dark">
                        {{ $story['title'] }}
                    </p>
                    <span class="rounded-full bg-white px-3 py-1 text-xs font-semibold text-brand-dark shadow-sm">
                        Lihat
                    </span>
                </div>
            </button>
            @endforeach
        </div>
    </div>
</section>

{{-- Modal preview untuk galeri produksi --}}
<dialog id="galleryPreview"
    class="m-0 h-screen max-h-none w-screen max-w-none overflow-hidden border-0 bg-transparent p-0 backdrop:bg-black/95">
    <div id="galleryPreviewPanel"
        class="relative grid h-[100dvh] w-[100vw] place-items-center overflow-hidden px-3 py-3 sm:px-6 sm:py-6">
        <div id="galleryPreviewFrame"
            class="relative flex w-fit max-w-[calc(100vw-1.5rem)] max-h-[calc(100dvh-1.5rem)] items-center justify-center rounded-[28px] bg-[#FFFDE7] p-4 shadow-[0_28px_80px_rgba(0,0,0,0.45)] sm:max-w-[calc(100vw-3rem)] sm:p-6">
            <button type="button" id="galleryCloseButton"
                class="absolute right-3 top-3 z-[100] inline-flex h-10 w-10 items-center justify-center rounded-full bg-brand-dark text-white shadow-xl transition-all duration-300 hover:scale-105 hover:bg-brand-gold hover:text-brand-dark sm:right-4 sm:top-4 sm:h-11 sm:w-11"
                aria-label="Tutup preview galeri">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="2">
                    <path d="M18 6 6 18"></path>
                    <path d="m6 6 12 12"></path>
                </svg>
            </button>

            <img id="galleryPreviewImage" src="" alt="Preview galeri Teng-teng Karomah"
                class="block h-auto w-auto rounded-[22px] object-contain">
        </div>

        <div id="galleryPreviewMeta"
            class="pointer-events-none absolute left-1/2 top-0 z-10 w-max max-w-[calc(100vw-2rem)] -translate-x-1/2 rounded-full bg-[#FFFDE7] px-4 py-2 text-center shadow-lg sm:max-w-[min(36rem,calc(100vw-4rem))] sm:px-5 sm:py-3">
            <p id="galleryPreviewTitle" class="text-sm font-semibold text-brand-dark sm:text-base"></p>
        </div>
    </div>
</dialog>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const preview = document.getElementById('galleryPreview');
        const previewPanel = document.getElementById('galleryPreviewPanel');
        const previewFrame = document.getElementById('galleryPreviewFrame');
        const previewImage = document.getElementById('galleryPreviewImage');
        const previewMeta = document.getElementById('galleryPreviewMeta');
        const previewTitle = document.getElementById('galleryPreviewTitle');
        const closeButton = document.getElementById('galleryCloseButton');
        const triggers = document.querySelectorAll('[data-gallery-trigger]');

        if (!preview || !previewPanel || !previewFrame || !previewImage || !previewMeta || !previewTitle || !closeButton || !triggers.length) {
            return;
        }

        const resetPreviewSize = () => {
            previewImage.style.width = '';
            previewImage.style.height = '';
            previewImage.style.maxWidth = '';
            previewImage.style.maxHeight = '';
            previewMeta.style.top = '';
            previewMeta.style.maxWidth = '';
        };

        const syncPreviewSize = () => {
            if (!preview.open || !previewImage.naturalWidth || !previewImage.naturalHeight) {
                return;
            }

            const viewportWidth = window.innerWidth;
            const viewportHeight = window.innerHeight;
            const panelPaddingX = viewportWidth < 640 ? 24 : 48;
            const panelPaddingY = viewportWidth < 640 ? 24 : 48;
            const framePaddingX = viewportWidth < 640 ? 24 : 32;
            const framePaddingY = viewportWidth < 640 ? 24 : 32;
            const closeSpace = viewportWidth < 640 ? 52 : 60;
            const gapSpace = 12;
            const titleHeight = previewMeta.offsetHeight || 44;

            const availableWidth = Math.max(220, viewportWidth - panelPaddingX - framePaddingX);
            const availableHeight = Math.max(
                220,
                viewportHeight - panelPaddingY - framePaddingY - closeSpace - titleHeight - gapSpace
            );

            const imageRatio = previewImage.naturalWidth / previewImage.naturalHeight;
            const availableRatio = availableWidth / availableHeight;

            if (imageRatio > availableRatio) {
                previewImage.style.width = `${availableWidth}px`;
                previewImage.style.height = 'auto';
            } else {
                previewImage.style.height = `${availableHeight}px`;
                previewImage.style.width = 'auto';
            }

            previewImage.style.maxWidth = `${availableWidth}px`;
            previewImage.style.maxHeight = `${availableHeight}px`;
            previewFrame.style.maxWidth = `${Math.min(viewportWidth - panelPaddingX, availableWidth + framePaddingX)}px`;
            previewFrame.style.maxHeight = `${Math.min(viewportHeight - panelPaddingY, availableHeight + framePaddingY)}px`;

            const frameRect = previewFrame.getBoundingClientRect();
            const metaTop = Math.min(viewportHeight - panelPaddingY - titleHeight, frameRect.bottom + gapSpace);

            previewMeta.style.top = `${metaTop}px`;
            previewMeta.style.maxWidth = `${Math.min(viewportWidth - panelPaddingX, 560)}px`;
        };

        const closePreview = () => {
            document.body.classList.remove('overflow-hidden');
            resetPreviewSize();
            if (typeof preview.close === 'function' && preview.open) {
                preview.close();
            }
        };

        const openPreview = (src, title) => {
            resetPreviewSize();
            previewImage.src = src;
            previewImage.alt = title || 'Preview galeri Teng-teng Karomah';
            previewTitle.textContent = title || 'Galeri produksi Teng-teng Karomah';
            document.body.classList.add('overflow-hidden');
            if (typeof preview.showModal === 'function') {
                preview.showModal();
            }

            if (previewImage.complete) {
                syncPreviewSize();
            } else {
                previewImage.onload = () => {
                    syncPreviewSize();
                };
            }
        };

        triggers.forEach((trigger) => {
            trigger.addEventListener('click', () => {
                openPreview(trigger.dataset.gallerySrc || '', trigger.dataset.galleryTitle || '');
            });
        });

        closeButton.addEventListener('click', closePreview);

        preview.addEventListener('click', (event) => {
            if (event.target === preview || !previewPanel.contains(event.target)) {
                closePreview();
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && preview.open) {
                closePreview();
            }
        });

        preview.addEventListener('close', () => {
            document.body.classList.remove('overflow-hidden');
            resetPreviewSize();
        });

        window.addEventListener('resize', syncPreviewSize);
    });
</script>
@endpush
