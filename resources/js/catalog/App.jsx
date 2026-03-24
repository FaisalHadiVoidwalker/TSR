import { useEffect, useState } from 'react';
import Header from './components/Header';
import HeroSection from './components/HeroSection';
import ValueBar from './components/ValueBar';
import ProductGrid from './components/ProductGrid';
import Footer from './components/Footer';
import { products } from './data/products';

const orderSuccessKey = 'karomah-order-success';

export default function App() {
    const [successMessage, setSuccessMessage] = useState('');

    useEffect(() => {
        try {
            const storedMessage = window.sessionStorage.getItem(orderSuccessKey);

            if (!storedMessage) {
                return;
            }

            const parsedMessage = JSON.parse(storedMessage);
            setSuccessMessage(parsedMessage?.message ?? 'Pesanan berhasil dikonfirmasi.');
            window.sessionStorage.removeItem(orderSuccessKey);
        } catch (error) {
            window.sessionStorage.removeItem(orderSuccessKey);
        }
    }, []);

    useEffect(() => {
        if (!successMessage) {
            return undefined;
        }

        const timeoutId = window.setTimeout(() => {
            setSuccessMessage('');
        }, 5000);

        return () => {
            window.clearTimeout(timeoutId);
        };
    }, [successMessage]);

    return (
        <div className="min-h-screen bg-transparent font-sans text-slate-900">
            {/* Header utama katalog. */}
            <Header />
            <main>
                {successMessage ? (
                    <div className="mx-auto max-w-7xl px-4 pt-4 sm:px-6 lg:px-8">
                        <div className="rounded-[24px] border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-medium text-emerald-700 shadow-sm">
                            {successMessage}
                        </div>
                    </div>
                ) : null}
                {/* Hero banner dengan CTA utama. */}
                <HeroSection />
                {/* Bar nilai produk. */}
                <ValueBar />
                {/* Grid katalog dengan dummy data produk. */}
                <ProductGrid products={products} />
            </main>
            {/* Footer informasi brand. */}
            <Footer />
        </div>
    );
}
