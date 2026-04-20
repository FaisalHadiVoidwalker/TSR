import { Navigate, useLocation } from "react-router-dom";
import { useAuth } from "../context/AuthContext";

export default function ProtectedRoute({ children }) {
    const location = useLocation();
    const { isAuthenticated, loading } = useAuth();

    if (loading) {
        return (
            <main className="flex min-h-screen items-center justify-center bg-slate-50 px-4 text-slate-700">
                <p className="text-sm font-medium">Memeriksa sesi login...</p>
            </main>
        );
    }

    if (!isAuthenticated) {
        return <Navigate replace state={{ from: location }} to="/login" />;
    }

    return children;
}
