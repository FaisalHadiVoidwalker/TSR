import ProductCard from './ProductCard';

export default function ProductGrid({ products }) {
    return (
        // Section katalog dengan grid yang aman di mobile dan desktop.
        <section id="katalog" className="py-[4.5rem] sm:py-20 lg:py-24">
            <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div className="mx-auto max-w-3xl text-center">
                    <p className="text-sm font-semibold uppercase tracking-[0.32em] text-brand-gold">
                        Katalog
                    </p>
                    <h2 className="mt-4 text-3xl font-bold text-brand-dark sm:text-4xl">
                        Produk Unggulan
                    </h2>
                    <p className="mt-4 text-base leading-8 text-slate-600">
                        Pilihan camilan khas Teng - Teng Karomah yang siap menemani momen santai
                        dengan rasa autentik dan kemasan yang praktis.
                    </p>
                </div>

                <div className="mt-10 grid gap-5 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                    {products.map((product) => (
                        <ProductCard key={product.id} product={product} />
                    ))}
                </div>
            </div>
        </section>
    );
}
