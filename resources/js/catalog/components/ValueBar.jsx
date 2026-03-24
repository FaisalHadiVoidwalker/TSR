import { Leaf, MapPinned, Truck } from 'lucide-react';

const values = [
    { icon: MapPinned, label: 'Produk Lokal' },
    { icon: Leaf, label: 'Tanpa Pengawet' },
    { icon: Truck, label: 'Hemat Ongkir' },
];

export default function ValueBar() {
    return (
        // Bar horizontal untuk menonjolkan value proposition.
        <section className="bg-brand-dark">
            <div className="mx-auto grid max-w-7xl gap-px px-4 sm:grid-cols-3 sm:px-6 lg:px-8">
                {values.map(({ icon: Icon, label }) => (
                    <div
                        key={label}
                        className="flex items-center justify-center gap-3 px-5 py-4 text-center text-sm font-medium text-white transition-colors duration-300 hover:bg-white/5 sm:px-6 sm:py-5 sm:text-base"
                    >
                        <Icon className="h-5 w-5 text-brand-gold" />
                        <span>{label}</span>
                    </div>
                ))}
            </div>
        </section>
    );
}
