import { LogIn, Menu, Search, ShoppingCart, X } from 'lucide-react';
import { useEffect, useState } from 'react';

const navItems = [
    { label: 'Beranda', href: '/' },
    { label: 'Katalog', href: '/katalog' },
    { label: 'Tentang Kami', href: '/tentang' },
];

const cartStorageKeys = ['karomah-cart', 'cart'];

function readCartCount() {
    for (const key of cartStorageKeys) {
        try {
            const rawValue = window.localStorage.getItem(key);

            if (!rawValue) {
                continue;
            }

            const parsedValue = JSON.parse(rawValue);

            if (Array.isArray(parsedValue)) {
                return parsedValue.reduce((sum, item) => sum + Number(item.qty || 0), 0);
            }
        } catch (error) {
            // Abaikan value rusak dan cek key berikutnya.
        }
    }

    return 0;
}

export default function Header() {
    const [mobileMenuOpen, setMobileMenuOpen] = useState(false);
    const [cartCount, setCartCount] = useState(0);

    useEffect(() => {
        const closeMenu = () => setMobileMenuOpen(false);
        const syncCartCount = () => setCartCount(readCartCount());

        syncCartCount();
        window.addEventListener('resize', closeMenu);
        window.addEventListener('storage', syncCartCount);
        window.addEventListener('karomah-cart-updated', syncCartCount);
        window.addEventListener('focus', syncCartCount);

        return () => {
            window.removeEventListener('resize', closeMenu);
            window.removeEventListener('storage', syncCartCount);
            window.removeEventListener('karomah-cart-updated', syncCartCount);
            window.removeEventListener('focus', syncCartCount);
        };
    }, []);

    return (
        // Header responsif dengan navigasi desktop dan hamburger mobile.
        <header
            id="beranda"
            className="sticky top-0 z-50 border-b border-white/10 bg-brand-dark/95 backdrop-blur"
        >
            <div className="mx-auto flex min-h-[60px] max-w-7xl items-center justify-between gap-3 px-4 py-2.5 sm:px-6 lg:min-h-[60px] lg:px-8">
                <a
                    href="/"
                    className="min-w-0 max-w-[220px] pr-3 text-pretty text-base font-semibold tracking-[0.04em] text-white transition-colors duration-300 hover:text-brand-gold sm:text-lg lg:text-xl"
                >
                    Teng - Teng Karomah
                </a>

                <nav className="hidden items-center gap-8 lg:flex">
                    {navItems.map((item) => (
                        <a
                            key={item.label}
                            href={item.href}
                            className="text-sm font-medium text-white/85 transition-colors duration-300 hover:text-brand-gold"
                        >
                            {item.label}
                        </a>
                    ))}
                </nav>

                <div className="hidden items-center gap-4 lg:flex">
                    <label className="flex h-10 min-w-[220px] items-center gap-3 rounded-full border border-white/15 bg-white px-4 text-sm text-brand-muted shadow-sm transition-all duration-300 focus-within:border-brand-gold focus-within:ring-2 focus-within:ring-brand-gold/30">
                        <Search className="h-4 w-4 text-brand-dark" />
                        <input
                            type="text"
                            placeholder="All Categories"
                            className="w-full bg-transparent text-brand-dark outline-none placeholder:text-brand-muted"
                        />
                    </label>
                    <a
                        href="/checkout"
                        className="relative flex h-10 w-10 items-center justify-center rounded-full border border-white/15 bg-white text-brand-dark shadow-sm transition-all duration-300 hover:-translate-y-0.5 hover:bg-brand-gold hover:text-brand-dark"
                        aria-label="Keranjang"
                    >
                        <span
                            className={`absolute -right-1.5 -top-1.5 min-w-[1.25rem] rounded-full bg-brand-gold px-1.5 py-0.5 text-center text-[10px] font-bold leading-none text-brand-dark shadow-sm ${cartCount > 0 ? '' : 'hidden'}`}
                        >
                            {cartCount}
                        </span>
                        <ShoppingCart className="h-5 w-5" />
                    </a>
                    <a
                        href="/login"
                        className="inline-flex h-10 items-center justify-center gap-2 rounded-full bg-brand-gold px-5 text-sm font-semibold text-brand-dark shadow-sm transition-all duration-300 hover:-translate-y-0.5 hover:bg-[#ffc535] hover:shadow-lg"
                    >
                        <LogIn className="h-4 w-4" />
                        Masuk
                    </a>
                </div>

                <button
                    type="button"
                    className="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-full border border-white/15 bg-white text-brand-dark shadow-sm transition-all duration-300 hover:bg-brand-gold lg:hidden"
                    aria-label={mobileMenuOpen ? 'Tutup menu' : 'Buka menu'}
                    aria-expanded={mobileMenuOpen}
                    onClick={() => setMobileMenuOpen((open) => !open)}
                >
                    {mobileMenuOpen ? <X className="h-5 w-5" /> : <Menu className="h-5 w-5" />}
                </button>
            </div>

            {mobileMenuOpen ? (
                <div className="fixed left-4 right-4 top-[76px] z-50 mx-auto max-w-sm overflow-hidden rounded-[24px] border border-white/10 bg-brand-dark shadow-2xl lg:hidden">
                    <div className="flex max-h-[calc(100vh-92px)] flex-col gap-5 overflow-y-auto px-4 py-5 sm:px-6">
                        <label className="flex h-11 items-center gap-3 rounded-full bg-white px-4 text-brand-muted shadow-sm">
                            <Search className="h-4 w-4 text-brand-dark" />
                            <input
                                type="text"
                                placeholder="All Categories"
                                className="w-full bg-transparent text-base text-brand-dark outline-none placeholder:text-brand-muted"
                            />
                        </label>

                        <nav className="flex flex-col gap-3">
                            {navItems.map((item) => (
                                <a
                                    key={item.label}
                                    href={item.href}
                                    className="rounded-2xl border border-white/10 px-4 py-3.5 text-sm font-medium text-white transition-all duration-300 hover:border-brand-gold hover:text-brand-gold"
                                    onClick={() => setMobileMenuOpen(false)}
                                >
                                    {item.label}
                                </a>
                            ))}
                        </nav>

                        <a
                            href="/checkout"
                            className="relative inline-flex h-11 items-center justify-center gap-3 rounded-full bg-brand-gold px-5 text-sm font-semibold text-brand-dark transition-all duration-300 hover:-translate-y-0.5 hover:shadow-lg"
                        >
                            <span
                                className={`absolute -right-1.5 -top-1.5 min-w-[1.25rem] rounded-full bg-white px-1.5 py-0.5 text-center text-[10px] font-bold leading-none text-brand-dark shadow-sm ${cartCount > 0 ? '' : 'hidden'}`}
                            >
                                {cartCount}
                            </span>
                            <ShoppingCart className="h-4 w-4" />
                            Keranjang
                        </a>

                        <a
                            href="/login"
                            className="inline-flex h-11 items-center justify-center gap-3 rounded-full border border-brand-gold bg-white px-5 text-sm font-semibold text-brand-dark transition-all duration-300 hover:-translate-y-0.5 hover:bg-brand-gold"
                            onClick={() => setMobileMenuOpen(false)}
                        >
                            <LogIn className="h-4 w-4" />
                            Masuk ke Akun
                        </a>
                    </div>
                </div>
            ) : null}
        </header>
    );
}
