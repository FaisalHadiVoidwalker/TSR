import { ShoppingBag } from 'lucide-react';

function formatPrice(price) {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
    }).format(price);
}

export default function ProductCard({ product }) {
    return (
        // Kartu produk reusable dengan hover state dan tombol pesan.
        <a
            href={`/produk/${product.slug}`}
            className="group block overflow-hidden rounded-[24px] border border-black/5 bg-white shadow-sm transition-all duration-300 hover:-translate-y-2 hover:shadow-xl sm:rounded-[28px]"
        >
            <div className="overflow-hidden p-4">
                <div className="overflow-hidden rounded-[20px] bg-brand-cream sm:rounded-[24px]">
                    <img
                        src={product.image}
                        alt={product.name}
                        className="h-56 w-full object-cover transition-transform duration-500 group-hover:scale-105 sm:h-64"
                    />
                </div>
            </div>

            <div className="space-y-4 px-5 pb-5">
                <div className="min-w-0 space-y-2">
                    <h3 className="text-pretty text-lg font-semibold text-brand-dark">
                        {product.name}
                    </h3>
                    <p className="text-sm leading-7 text-slate-600">{product.description}</p>
                </div>

                <div className="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                    <div className="min-w-0">
                        <p className="text-xs font-medium uppercase tracking-[0.24em] text-brand-muted">
                            Harga
                        </p>
                        <p className="mt-1 text-xl font-bold text-brand-dark">
                            {formatPrice(product.price)}
                        </p>
                    </div>

                    <span className="inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-full bg-brand-gold px-5 py-3 text-sm font-semibold text-brand-dark transition-all duration-300 group-hover:-translate-y-0.5 group-hover:bg-[#ffc535] group-hover:shadow-lg sm:w-auto">
                        <ShoppingBag className="h-4 w-4" />
                        Pesan
                    </span>
                </div>
            </div>
        </a>
    );
}
