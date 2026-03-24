import { ArrowRight, BadgeCheck } from 'lucide-react';

export default function HeroSection() {
    return (
        // Hero dengan background produk, overlay gelap, dan CTA.
        <section className="relative isolate overflow-hidden">
            <div className="absolute inset-0">
                <img
                    src="/img/hero-product.png"
                    alt="Produk Teng-Teng Karomah"
                    className="h-full w-full object-cover object-center"
                />
                <div className="absolute inset-0 bg-brand-dark/72" />
                <div className="absolute inset-0 bg-[linear-gradient(180deg,rgba(26,36,33,0.96)_0%,rgba(26,36,33,0.88)_48%,rgba(26,36,33,0.72)_100%)] lg:bg-[linear-gradient(90deg,rgba(26,36,33,0.96)_0%,rgba(26,36,33,0.86)_42%,rgba(26,36,33,0.6)_100%)]" />
            </div>

            <div className="relative mx-auto grid max-w-7xl gap-8 px-4 py-12 sm:px-6 sm:py-16 md:py-20 lg:grid-cols-[minmax(0,1.2fr)_minmax(280px,0.8fr)] lg:items-center lg:px-8 lg:py-28">
                <div className="max-w-3xl">
                    <div className="mb-5 inline-flex max-w-full items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3 py-2 text-xs font-medium text-white/90 backdrop-blur sm:px-4 sm:text-sm">
                        <BadgeCheck className="h-4 w-4 text-brand-gold" />
                        Camilan lokal khas Majalengka
                    </div>

                    <h1 className="max-w-3xl text-pretty text-3xl font-bold leading-tight text-white sm:text-5xl lg:text-6xl">
                        Camilan Tradisional Teng - Teng Karomah
                    </h1>
                    <p className="mt-4 max-w-2xl text-pretty text-sm leading-7 text-white/80 sm:mt-5 sm:text-lg sm:leading-8">
                        Renyah, legit, dan dibuat dari bahan pilihan tanpa pengawet. Nikmati
                        rasa tradisional yang hangat untuk teman minum teh, oleh-oleh, atau stok
                        camilan keluarga.
                    </p>
                </div>

                <div className="flex items-center justify-start lg:justify-end">
                    <div className="w-full max-w-md rounded-[28px] border border-white/10 bg-white/10 p-5 shadow-2xl backdrop-blur-sm transition-transform duration-500 hover:-translate-y-1 sm:rounded-[32px] sm:p-6 sm:backdrop-blur-md">
                        <p className="text-xs font-medium uppercase tracking-[0.24em] text-brand-gold sm:text-sm sm:tracking-[0.28em]">
                            Produk Favorit
                        </p>
                        <p className="mt-3 text-xl font-semibold text-white sm:mt-4 sm:text-2xl">
                            Cita rasa klasik dengan tampilan modern.
                        </p>
                        <p className="mt-3 text-sm leading-6 text-white/75 sm:leading-7">
                            Siap dipesan untuk konsumsi pribadi, hampers, dan oleh-oleh khas
                            daerah.
                        </p>
                        <a
                            href="#katalog"
                            className="mt-6 inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-full bg-brand-gold px-6 py-3.5 text-sm font-semibold text-brand-dark shadow-lg shadow-brand-gold/20 transition-all duration-300 hover:-translate-y-1 hover:bg-[#ffc535] hover:shadow-xl sm:mt-8 sm:py-4"
                        >
                            Pesan Sekarang
                            <ArrowRight className="h-4 w-4" />
                        </a>
                    </div>
                </div>
            </div>
        </section>
    );
}
