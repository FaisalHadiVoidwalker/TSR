export default function Footer() {
    return (
        // Footer tiga kolom dengan separator vertikal di desktop.
        <footer id="tentang" className="bg-brand-dark py-10 text-white">
            <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div className="grid gap-6 text-center md:grid-cols-3 md:text-left">
                    <div className="space-y-3 pb-6 md:pb-0 md:pr-8 md:[border-right:1px_solid_rgba(255,255,255,0.24)]">
                        <p className="text-lg font-semibold">Teng - Teng Karomah</p>
                        <p className="text-sm leading-7 text-white/70">
                            Camilan tradisional yang diracik dari resep keluarga dengan rasa yang
                            konsisten dan kualitas bahan yang terjaga.
                        </p>
                    </div>

                    <div className="space-y-3 pb-6 md:px-8 md:pb-0 md:[border-right:1px_solid_rgba(255,255,255,0.24)]">
                        <p className="text-lg font-semibold">Lokasi & Layanan</p>
                        <p className="text-sm leading-7 text-white/70">
                            Malausma, Majalengka
                            <br />
                            Buka untuk pesanan harian, hampers, dan oleh-oleh.
                        </p>
                    </div>

                    <div className="space-y-3 md:pl-8">
                        <p className="text-lg font-semibold">Kontak</p>
                        <p className="text-sm leading-7 text-white/70">
                            Instagram: @TSR.karomah
                            <br />
                            Siap melayani pemesanan dengan pengiriman yang aman.
                        </p>
                    </div>
                </div>
            </div>
        </footer>
    );
}
