import { Navigate, useLocation } from "react-router-dom";
import { useAuth } from "../context/AuthContext";

export default function ProtectedRoute({ allowedRoles = null, children }) {
    const location = useLocation();
    const { hasRole, isAuthenticated, loading, user } = useAuth();

    if (loading) {
        return (
            <div className="flex min-h-screen items-center justify-center bg-gray-50">
                <div className="text-center">
                    <div className="mx-auto mb-4 h-12 w-12 animate-spin rounded-full border-b-2 border-blue-600" />
                    <p className="text-gray-600">Memeriksa sesi login...</p>
                </div>
            </div>
        );
    }

    if (!isAuthenticated) {
        return (
            <Navigate
                replace
                state={{ from: location.pathname }}
                to="/login"
            />
        );
    }

    if (allowedRoles && !hasRole(allowedRoles)) {
        const allowedRoleText = Array.isArray(allowedRoles)
            ? allowedRoles.join(", ")
            : allowedRoles;

        return (
            <div className="flex min-h-screen items-center justify-center bg-gray-50 px-4">
                <div className="max-w-md rounded-lg bg-white p-8 text-center shadow">
                    <h1 className="mb-3 text-2xl font-bold text-red-600">
                        Akses ditolak
                    </h1>
                    <p className="text-gray-700">
                        Role kamu tidak memiliki izin untuk membuka halaman ini.
                    </p>
                    <p className="mt-3 text-sm text-gray-500">
                        Role kamu: {user?.role || "-"}
                    </p>
                    <p className="text-sm text-gray-500">
                        Role yang diizinkan: {allowedRoleText}
                    </p>
                </div>
            </div>
        );
    }

    return children;
}
