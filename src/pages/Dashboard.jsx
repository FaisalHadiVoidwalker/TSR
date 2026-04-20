import { useEffect, useState } from "react";
import { useAuth } from "../context/AuthContext";

export default function Dashboard() {
    const { user, logout, refreshUser } = useAuth();
    const [loadingProfile, setLoadingProfile] = useState(false);
    const [error, setError] = useState("");

    useEffect(() => {
        let ignore = false;

        async function loadProfile() {
            setLoadingProfile(true);
            setError("");

            try {
                await refreshUser();
            } catch (profileError) {
                if (!ignore) {
                    setError(
                        profileError.response?.data?.message ||
                            "Gagal mengambil data profile. Silakan login ulang.",
                    );
                }
            } finally {
                if (!ignore) {
                    setLoadingProfile(false);
                }
            }
        }

        loadProfile();

        return () => {
            ignore = true;
        };
    }, [refreshUser]);

    return (
        <main className="min-h-screen bg-slate-50 px-4 py-10 text-slate-900">
            <section className="mx-auto w-full max-w-3xl">
                <div className="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p className="text-sm font-semibold uppercase tracking-wide text-emerald-700">
                            Teng - Teng Karomah
                        </p>
                        <h1 className="mt-2 text-3xl font-bold">Dashboard</h1>
                        <p className="mt-2 text-sm text-slate-600">
                            Halaman ini hanya bisa dibuka dengan token JWT yang valid.
                        </p>
                    </div>

                    <button
                        className="rounded bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700"
                        onClick={logout}
                        type="button"
                    >
                        Logout
                    </button>
                </div>

                {error ? (
                    <div className="mb-5 rounded border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                        {error}
                    </div>
                ) : null}

                <div className="rounded border border-slate-200 bg-white p-5 shadow-sm">
                    <div className="mb-4 flex items-center justify-between gap-4">
                        <h2 className="text-lg font-semibold">Profile User</h2>
                        <span className="rounded bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                            {loadingProfile ? "Memuat..." : "Authenticated"}
                        </span>
                    </div>

                    <dl className="grid gap-4 sm:grid-cols-2">
                        <div>
                            <dt className="text-xs font-semibold uppercase tracking-wide text-slate-500">Nama</dt>
                            <dd className="mt-1 text-sm text-slate-800">{user?.name || "-"}</dd>
                        </div>

                        <div>
                            <dt className="text-xs font-semibold uppercase tracking-wide text-slate-500">Email</dt>
                            <dd className="mt-1 text-sm text-slate-800">{user?.email || "-"}</dd>
                        </div>

                        <div>
                            <dt className="text-xs font-semibold uppercase tracking-wide text-slate-500">Role</dt>
                            <dd className="mt-1 text-sm text-slate-800">{user?.role || "-"}</dd>
                        </div>

                        <div>
                            <dt className="text-xs font-semibold uppercase tracking-wide text-slate-500">User ID</dt>
                            <dd className="mt-1 text-sm text-slate-800">{user?.id || "-"}</dd>
                        </div>
                    </dl>
                </div>
            </section>
        </main>
    );
}
