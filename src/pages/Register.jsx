import { useEffect, useState } from "react";
import { Link, useNavigate } from "react-router-dom";
import { useAuth } from "../context/AuthContext";

function getErrorMessage(error) {
    return (
        error.response?.data?.message ||
        Object.values(error.response?.data?.errors || {})?.[0]?.[0] ||
        error.message ||
        "Register gagal. Periksa data yang kamu isi."
    );
}

export default function Register() {
    const navigate = useNavigate();
    const { isAuthenticated, loading: authLoading, register } = useAuth();
    const [name, setName] = useState("");
    const [email, setEmail] = useState("");
    const [password, setPassword] = useState("");
    const [passwordConfirmation, setPasswordConfirmation] = useState("");
    const [showPassword, setShowPassword] = useState(false);
    const [submitting, setSubmitting] = useState(false);
    const [error, setError] = useState("");

    useEffect(() => {
        if (!authLoading && isAuthenticated) {
            navigate("/dashboard", { replace: true });
        }
    }, [authLoading, isAuthenticated, navigate]);

    async function handleSubmit(event) {
        event.preventDefault();
        setError("");

        if (!email.trim()) {
            setError("Email wajib diisi.");
            return;
        }

        if (password.length < 8) {
            setError("Password minimal 8 karakter.");
            return;
        }

        if (password !== passwordConfirmation) {
            setError("Konfirmasi password tidak sama.");
            return;
        }

        setSubmitting(true);

        try {
            await register({
                name: name.trim() || undefined,
                email: email.trim(),
                password,
                passwordConfirmation,
            });
        } catch (registerError) {
            setError(getErrorMessage(registerError));
        } finally {
            setSubmitting(false);
        }
    }

    const isButtonDisabled = submitting || authLoading;

    return (
        <main className="min-h-screen bg-slate-50 px-4 py-10 text-slate-900">
            <section className="mx-auto w-full max-w-md">
                <div className="mb-8">
                    <p className="text-sm font-semibold uppercase tracking-wide text-emerald-700">
                        Teng - Teng Karomah
                    </p>
                    <h1 className="mt-2 text-3xl font-bold">Daftar akun</h1>
                    <p className="mt-2 text-sm text-slate-600">
                        Buat akun customer untuk mencoba alur autentikasi JWT.
                    </p>
                </div>

                <form className="space-y-5" onSubmit={handleSubmit}>
                    {error ? (
                        <div className="rounded border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                            {error}
                        </div>
                    ) : null}

                    <div>
                        <label className="mb-2 block text-sm font-medium" htmlFor="name">
                            Nama
                        </label>
                        <input
                            autoComplete="name"
                            className="w-full rounded border border-slate-300 px-3 py-2 text-sm outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100"
                            disabled={isButtonDisabled}
                            id="name"
                            name="name"
                            onChange={(event) => setName(event.target.value)}
                            placeholder="Nama kamu"
                            type="text"
                            value={name}
                        />
                    </div>

                    <div>
                        <label className="mb-2 block text-sm font-medium" htmlFor="email">
                            Email
                        </label>
                        <input
                            autoComplete="email"
                            className="w-full rounded border border-slate-300 px-3 py-2 text-sm outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100"
                            disabled={isButtonDisabled}
                            id="email"
                            inputMode="email"
                            name="email"
                            onChange={(event) => setEmail(event.target.value)}
                            placeholder="customer@example.com"
                            type="email"
                            value={email}
                        />
                    </div>

                    <div>
                        <label className="mb-2 block text-sm font-medium" htmlFor="password">
                            Password
                        </label>
                        <div className="flex overflow-hidden rounded border border-slate-300 focus-within:border-emerald-600 focus-within:ring-2 focus-within:ring-emerald-100">
                            <input
                                autoComplete="new-password"
                                className="min-w-0 flex-1 px-3 py-2 text-sm outline-none"
                                disabled={isButtonDisabled}
                                id="password"
                                name="password"
                                onChange={(event) => setPassword(event.target.value)}
                                placeholder="Minimal 8 karakter"
                                type={showPassword ? "text" : "password"}
                                value={password}
                            />
                            <button
                                className="border-l border-slate-300 px-3 text-sm font-medium text-slate-700 hover:bg-slate-100 disabled:cursor-not-allowed disabled:opacity-60"
                                disabled={isButtonDisabled}
                                onClick={() => setShowPassword((current) => !current)}
                                type="button"
                            >
                                {showPassword ? "Sembunyikan" : "Lihat"}
                            </button>
                        </div>
                    </div>

                    <div>
                        <label className="mb-2 block text-sm font-medium" htmlFor="passwordConfirmation">
                            Konfirmasi Password
                        </label>
                        <input
                            autoComplete="new-password"
                            className="w-full rounded border border-slate-300 px-3 py-2 text-sm outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100"
                            disabled={isButtonDisabled}
                            id="passwordConfirmation"
                            name="passwordConfirmation"
                            onChange={(event) => setPasswordConfirmation(event.target.value)}
                            placeholder="Ulangi password"
                            type={showPassword ? "text" : "password"}
                            value={passwordConfirmation}
                        />
                    </div>

                    <button
                        className="w-full rounded bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-800 disabled:cursor-not-allowed disabled:opacity-70"
                        disabled={isButtonDisabled}
                        type="submit"
                    >
                        {submitting ? "Memproses..." : "Daftar"}
                    </button>
                </form>

                <p className="mt-6 text-sm text-slate-600">
                    Sudah punya akun?{" "}
                    <Link className="font-semibold text-emerald-700 hover:text-emerald-800" to="/login">
                        Login
                    </Link>
                </p>
            </section>
        </main>
    );
}
