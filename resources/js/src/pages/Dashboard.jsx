import { useEffect, useState } from "react";
import { Link } from "react-router-dom";
import { useAuth } from "../context/AuthContext";
import { createAdminSession } from "../services/api";

export default function Dashboard() {
    const { logout, refreshUser, user } = useAuth();
    const [adminLoadingTarget, setAdminLoadingTarget] = useState("");
    const [adminSessionError, setAdminSessionError] = useState("");
    const [profileError, setProfileError] = useState("");
    const [refreshing, setRefreshing] = useState(false);
    const isAdmin = user?.role === "admin";

    useEffect(() => {
        let active = true;

        async function loadProfile() {
            setRefreshing(true);
            setProfileError("");

            try {
                await refreshUser();
            } catch (error) {
                if (active) {
                    setProfileError(
                        error.response?.data?.message ||
                            "Gagal mengambil data profile.",
                    );
                }
            } finally {
                if (active) {
                    setRefreshing(false);
                }
            }
        }

        loadProfile();

        return () => {
            active = false;
        };
    }, [refreshUser]);

    const openAdminPanel = async (targetPath) => {
        setAdminSessionError("");
        setAdminLoadingTarget(targetPath);

        try {
            await createAdminSession();
            window.location.assign(targetPath);
        } catch (error) {
            setAdminSessionError(
                error.response?.data?.message ||
                    "Gagal membuka panel admin. Pastikan akun kamu memiliki role admin.",
            );
        } finally {
            setAdminLoadingTarget("");
        }
    };

    return (
        <div className="min-h-screen bg-gray-50">
            <nav className="bg-white shadow">
                <div className="mx-auto flex max-w-6xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
                    <div>
                        <h1 className="text-2xl font-bold text-gray-900">
                            Teng - Teng Karomah
                        </h1>
                        <p className="text-sm text-gray-600">
                            Dashboard autentikasi JWT
                        </p>
                    </div>
                    <button
                        className="rounded-md bg-red-600 px-4 py-2 font-medium text-white hover:bg-red-700"
                        onClick={logout}
                        type="button"
                    >
                        Logout
                    </button>
                </div>
            </nav>

            <main className="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8">
                <div className="rounded-lg bg-white p-8 shadow">
                    <div className="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                        <div>
                            <h2 className="text-3xl font-bold text-gray-900">
                                Profile
                            </h2>
                            <p className="mt-1 text-sm text-gray-600">
                                Data ini diambil dari endpoint protected
                                /profile.
                            </p>
                        </div>
                        <button
                            className="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:opacity-50"
                            disabled={refreshing}
                            onClick={refreshUser}
                            type="button"
                        >
                            {refreshing ? "Memuat..." : "Refresh profile"}
                        </button>
                    </div>

                    {profileError && (
                        <div className="mb-6 rounded border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                            {profileError}
                        </div>
                    )}

                    {adminSessionError && (
                        <div className="mb-6 rounded border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                            {adminSessionError}
                        </div>
                    )}

                    <div className="grid gap-4 md:grid-cols-3">
                        <div className="rounded-lg border border-gray-200 p-4">
                            <p className="text-sm text-gray-500">Nama</p>
                            <p className="mt-1 font-semibold text-gray-900">
                                {user?.name || "-"}
                            </p>
                        </div>
                        <div className="rounded-lg border border-gray-200 p-4">
                            <p className="text-sm text-gray-500">Email</p>
                            <p className="mt-1 break-all font-semibold text-gray-900">
                                {user?.email || "-"}
                            </p>
                        </div>
                        <div className="rounded-lg border border-gray-200 p-4">
                            <p className="text-sm text-gray-500">Role</p>
                            <p className="mt-1 font-semibold text-gray-900">
                                {user?.role || "-"}
                            </p>
                        </div>
                    </div>

                    {isAdmin && (
                        <div className="mt-8 border-t pt-6">
                            <div className="mb-4">
                                <p className="text-sm font-semibold uppercase tracking-wide text-blue-700">
                                    Menu Admin
                                </p>
                                <h3 className="mt-1 text-2xl font-bold text-gray-900">
                                    Manajemen toko
                                </h3>
                                <p className="mt-1 text-sm text-gray-600">
                                    Akses ini hanya tampil untuk akun dengan
                                    role admin.
                                </p>
                            </div>

                            <div className="grid gap-4 md:grid-cols-3">
                                <button
                                    className="rounded-lg border border-blue-100 bg-blue-50 p-5 text-left hover:border-blue-300 disabled:opacity-60"
                                    disabled={Boolean(adminLoadingTarget)}
                                    onClick={() =>
                                        openAdminPanel("/admin/dashboard")
                                    }
                                    type="button"
                                >
                                    <p className="font-semibold text-blue-900">
                                        Ringkasan Admin
                                    </p>
                                    <p className="mt-2 text-sm leading-6 text-blue-700">
                                        Lihat total produk, pesanan hari ini,
                                        dan estimasi pendapatan.
                                    </p>
                                    <span className="mt-4 inline-block text-sm font-semibold text-blue-800">
                                        {adminLoadingTarget ===
                                        "/admin/dashboard"
                                            ? "Membuka..."
                                            : "Buka dashboard"}
                                    </span>
                                </button>

                                <button
                                    className="rounded-lg border border-emerald-100 bg-emerald-50 p-5 text-left hover:border-emerald-300 disabled:opacity-60"
                                    disabled={Boolean(adminLoadingTarget)}
                                    onClick={() =>
                                        openAdminPanel("/admin/products")
                                    }
                                    type="button"
                                >
                                    <p className="font-semibold text-emerald-900">
                                        Kelola Produk
                                    </p>
                                    <p className="mt-2 text-sm leading-6 text-emerald-700">
                                        Tambah, edit, hapus produk, dan ubah
                                        status stok.
                                    </p>
                                    <span className="mt-4 inline-block text-sm font-semibold text-emerald-800">
                                        {adminLoadingTarget ===
                                        "/admin/products"
                                            ? "Membuka..."
                                            : "Buka produk"}
                                    </span>
                                </button>

                                <button
                                    className="rounded-lg border border-amber-100 bg-amber-50 p-5 text-left hover:border-amber-300 disabled:opacity-60"
                                    disabled={Boolean(adminLoadingTarget)}
                                    onClick={() =>
                                        openAdminPanel("/admin/orders")
                                    }
                                    type="button"
                                >
                                    <p className="font-semibold text-amber-900">
                                        Pesanan Masuk
                                    </p>
                                    <p className="mt-2 text-sm leading-6 text-amber-700">
                                        Pantau data pesanan dan detail item
                                        customer.
                                    </p>
                                    <span className="mt-4 inline-block text-sm font-semibold text-amber-800">
                                        {adminLoadingTarget === "/admin/orders"
                                            ? "Membuka..."
                                            : "Buka pesanan"}
                                    </span>
                                </button>
                            </div>
                        </div>
                    )}

                    <div className="mt-8 border-t pt-6">
                        <h3 className="mb-3 text-lg font-semibold text-gray-900">
                            Quick access
                        </h3>
                        <div className="flex flex-wrap gap-3">
                            <Link
                                className="rounded-md bg-gray-200 px-4 py-2 text-gray-900 hover:bg-gray-300"
                                to="/katalog"
                            >
                                Katalog
                            </Link>
                            <button
                                className="rounded-md bg-red-100 px-4 py-2 text-red-800 hover:bg-red-200"
                                onClick={logout}
                                type="button"
                            >
                                Logout
                            </button>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    );
}
