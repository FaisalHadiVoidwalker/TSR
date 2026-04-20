import { useEffect, useState } from "react";
import { Link, useNavigate, useSearchParams } from "react-router-dom";
import { useAuth } from "../context/AuthContext";
import { getGoogleRedirectUrl } from "../services/api";

export default function Login() {
    const [email, setEmail] = useState("");
    const [password, setPassword] = useState("");
    const [showPassword, setShowPassword] = useState(false);
    const [submitting, setSubmitting] = useState(false);
    const [localError, setLocalError] = useState("");
    const [searchParams] = useSearchParams();
    const navigate = useNavigate();
    const {
        acceptOAuthSession,
        error: authError,
        isAuthenticated,
        loading: authLoading,
        login,
    } = useAuth();

    useEffect(() => {
        if (!authLoading && isAuthenticated) {
            navigate("/dashboard", { replace: true });
        }
    }, [authLoading, isAuthenticated, navigate]);

    useEffect(() => {
        const oauthError = searchParams.get("oauth_error");
        const oauthToken = searchParams.get("token");
        const refreshToken = searchParams.get("refresh_token") || "";

        if (oauthError) {
            setLocalError(decodeURIComponent(oauthError));
            window.history.replaceState({}, document.title, "/login");
            return;
        }

        if (!oauthToken) {
            return;
        }

        let active = true;

        async function storeOAuthSession() {
            setSubmitting(true);
            const result = await acceptOAuthSession({
                token: oauthToken,
                refreshToken,
            });

            window.history.replaceState({}, document.title, "/login");

            if (!active) {
                return;
            }

            setSubmitting(false);

            if (result.success) {
                navigate("/dashboard", { replace: true });
                return;
            }

            setLocalError(result.error || "Login Google gagal.");
        }

        storeOAuthSession();

        return () => {
            active = false;
        };
    }, [acceptOAuthSession, navigate, searchParams]);

    const handleSubmit = async (event) => {
        event.preventDefault();
        setLocalError("");

        if (!email.trim() || !password) {
            setLocalError("Email dan password wajib diisi.");
            return;
        }

        setSubmitting(true);
        const result = await login(email.trim(), password);
        setSubmitting(false);

        if (result.success) {
            navigate("/dashboard", { replace: true });
            return;
        }

        setLocalError(result.error || "Login gagal.");
    };

    const handleGoogleLogin = () => {
        window.location.href = getGoogleRedirectUrl();
    };

    const errorMessage = localError || authError;

    return (
        <main className="flex min-h-screen items-center justify-center bg-slate-50 px-4 py-10 text-slate-900 sm:px-6 lg:px-8">
            <section className="w-full max-w-md">
                <div className="mb-6 text-center">
                    <Link
                        className="text-sm font-semibold uppercase tracking-[0.28em] text-brand-gold"
                        to="/"
                    >
                        Teng - Teng Karomah
                    </Link>
                    <h1 className="mt-3 text-3xl font-bold text-brand-dark">
                        Masuk ke Akun
                    </h1>
                    <p className="mt-2 text-sm leading-6 text-slate-600">
                        Login manual, masuk dengan Google, atau daftar akun baru
                        untuk melanjutkan.
                    </p>
                </div>

                <div className="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                    {errorMessage && (
                        <div className="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                            {errorMessage}
                        </div>
                    )}

                    <form className="space-y-5" onSubmit={handleSubmit}>
                        <div>
                            <label
                                className="mb-1 block text-sm font-medium text-slate-700"
                                htmlFor="email"
                            >
                                Email
                            </label>
                            <input
                                autoComplete="email"
                                className="block w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm shadow-sm outline-none transition focus:border-brand-gold focus:ring-2 focus:ring-brand-gold/30"
                                id="email"
                                onChange={(event) =>
                                    setEmail(event.target.value)
                                }
                                placeholder="contoh@email.com"
                                required
                                type="email"
                                value={email}
                            />
                        </div>

                        <div>
                            <label
                                className="mb-1 block text-sm font-medium text-slate-700"
                                htmlFor="password"
                            >
                                Password
                            </label>
                            <div className="flex gap-2">
                                <input
                                    autoComplete="current-password"
                                    className="block w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm shadow-sm outline-none transition focus:border-brand-gold focus:ring-2 focus:ring-brand-gold/30"
                                    id="password"
                                    onChange={(event) =>
                                        setPassword(event.target.value)
                                    }
                                    placeholder="Masukkan password"
                                    required
                                    type={showPassword ? "text" : "password"}
                                    value={password}
                                />
                                <button
                                    className="rounded-lg border border-slate-300 px-3 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-50"
                                    onClick={() =>
                                        setShowPassword((current) => !current)
                                    }
                                    type="button"
                                >
                                    {showPassword ? "Tutup" : "Lihat"}
                                </button>
                            </div>
                        </div>

                        <button
                            className="inline-flex w-full items-center justify-center rounded-lg bg-brand-dark px-4 py-3 text-sm font-semibold text-white transition hover:bg-brand-dark/90 focus:outline-none focus:ring-2 focus:ring-brand-gold focus:ring-offset-2 disabled:opacity-60"
                            disabled={submitting || authLoading}
                            type="submit"
                        >
                            {submitting ? "Memproses..." : "Login"}
                        </button>
                    </form>

                    <div className="my-6 flex items-center gap-3">
                        <div className="h-px flex-1 bg-slate-200" />
                        <span className="text-sm text-slate-500">Atau</span>
                        <div className="h-px flex-1 bg-slate-200" />
                    </div>

                    <button
                        className="inline-flex w-full items-center justify-center rounded-lg border border-slate-300 px-4 py-3 text-sm font-semibold text-brand-dark transition hover:border-brand-gold hover:bg-brand-gold/10 disabled:opacity-60"
                        disabled={submitting}
                        onClick={handleGoogleLogin}
                        type="button"
                    >
                        Login dengan Google
                    </button>

                    <div className="mt-6 grid gap-3 border-t border-slate-100 pt-5 text-center text-sm">
                        <p className="text-slate-600">
                            Belum punya akun?{" "}
                            <Link
                                className="font-semibold text-brand-dark hover:text-brand-gold"
                                to="/register"
                            >
                                Daftar sekarang
                            </Link>
                        </p>
                        <Link
                            className="font-medium text-slate-600 hover:text-brand-dark"
                            to="/"
                        >
                            Kembali ke beranda
                        </Link>
                        <a
                            className="font-medium text-slate-500 hover:text-brand-dark"
                            href="/admin/login"
                        >
                            Login panel admin lama
                        </a>
                    </div>
                </div>
            </section>
        </main>
    );
}
