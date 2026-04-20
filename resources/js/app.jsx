import React from "react";
import ReactDOM from "react-dom/client";
import { BrowserRouter, Navigate, Route, Routes } from "react-router-dom";
import "./bootstrap";
import "../css/app.css";
import CatalogApp from "./catalog/App";
import ProtectedRoute from "./src/components/ProtectedRoute";
import { AuthProvider } from "./src/context/AuthContext";
import Dashboard from "./src/pages/Dashboard";
import Login from "./src/pages/Login";
import Register from "./src/pages/Register";

function AuthRouter() {
    return (
        <BrowserRouter>
            <AuthProvider>
                <Routes>
                    <Route element={<CatalogApp />} path="/" />
                    <Route element={<CatalogApp />} path="/katalog" />
                    <Route element={<Login />} path="/login" />
                    <Route element={<Register />} path="/register" />
                    <Route
                        element={
                            <ProtectedRoute>
                                <Dashboard />
                            </ProtectedRoute>
                        }
                        path="/dashboard"
                    />
                    <Route element={<Navigate replace to="/" />} path="*" />
                </Routes>
            </AuthProvider>
        </BrowserRouter>
    );
}

// Mount React ke root yang disediakan oleh Blade.
const rootElement = document.getElementById("root");

if (rootElement) {
    ReactDOM.createRoot(rootElement).render(
        <React.StrictMode>
            <AuthRouter />
        </React.StrictMode>,
    );
}
