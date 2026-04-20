import axios from "axios";

export const TOKEN_KEY = "token";
export const REFRESH_TOKEN_KEY = "refresh_token";
export const USER_KEY = "user";

function canUseLocalStorage() {
    return (
        typeof window !== "undefined" &&
        typeof window.localStorage !== "undefined"
    );
}

function normalizeBaseUrl(url) {
    return url.replace(/\/+$/, "");
}

function resolveApiBaseUrl() {
    const configuredUrl =
        import.meta.env.VITE_API_BASE_URL || import.meta.env.VITE_API_URL;

    if (configuredUrl) {
        return normalizeBaseUrl(configuredUrl);
    }

    return "/api";
}

export const API_BASE_URL = resolveApiBaseUrl();

const api = axios.create({
    baseURL: API_BASE_URL,
    headers: {
        Accept: "application/json",
        "Content-Type": "application/json",
    },
});

export function getToken() {
    if (!canUseLocalStorage()) {
        return null;
    }

    return window.localStorage.getItem(TOKEN_KEY);
}

export function getRefreshToken() {
    if (!canUseLocalStorage()) {
        return null;
    }

    return window.localStorage.getItem(REFRESH_TOKEN_KEY);
}

export function getStoredUser() {
    if (!canUseLocalStorage()) {
        return null;
    }

    const storedUser = window.localStorage.getItem(USER_KEY);

    if (!storedUser) {
        return null;
    }

    try {
        return JSON.parse(storedUser);
    } catch {
        window.localStorage.removeItem(USER_KEY);
        return null;
    }
}

export function setAuthStorage({ token, refreshToken, user }) {
    if (!canUseLocalStorage()) {
        return;
    }

    if (token) {
        window.localStorage.setItem(TOKEN_KEY, token);
    }

    if (refreshToken) {
        window.localStorage.setItem(REFRESH_TOKEN_KEY, refreshToken);
    }

    if (user) {
        window.localStorage.setItem(USER_KEY, JSON.stringify(user));
    }
}

export function setStoredUser(user) {
    if (!canUseLocalStorage()) {
        return;
    }

    if (user) {
        window.localStorage.setItem(USER_KEY, JSON.stringify(user));
        return;
    }

    window.localStorage.removeItem(USER_KEY);
}

export function clearAuthStorage() {
    if (!canUseLocalStorage()) {
        return;
    }

    window.localStorage.removeItem(TOKEN_KEY);
    window.localStorage.removeItem(REFRESH_TOKEN_KEY);
    window.localStorage.removeItem(USER_KEY);
}

export function getGoogleRedirectUrl() {
    return `${API_BASE_URL}/auth/google/redirect`;
}

export function getCsrfToken() {
    if (typeof document === "undefined") {
        return "";
    }

    return document
        .querySelector('meta[name="csrf-token"]')
        ?.getAttribute("content") || "";
}

export function redirectToLogin() {
    if (
        typeof window !== "undefined" &&
        window.location.pathname !== "/login"
    ) {
        window.location.assign("/login");
    }
}

api.interceptors.request.use(
    (config) => {
        const token = getToken();

        if (token) {
            config.headers = config.headers || {};
            config.headers.Authorization = `Bearer ${token}`;
        }

        return config;
    },
    (error) => Promise.reject(error),
);

api.interceptors.response.use(
    (response) => response,
    async (error) => {
        const originalRequest = error.config || {};
        const isUnauthorized = error.response?.status === 401;
        const isRefreshRequest = originalRequest.url?.includes("/auth/refresh");

        if (isUnauthorized && !originalRequest._retry && !isRefreshRequest) {
            const refreshToken = getRefreshToken();

            if (refreshToken) {
                originalRequest._retry = true;

                try {
                    const response = await axios.post(
                        `${API_BASE_URL}/auth/refresh`,
                        { refresh_token: refreshToken },
                        {
                            headers: {
                                Accept: "application/json",
                                "Content-Type": "application/json",
                            },
                        },
                    );

                    const tokenData = response.data?.token || {};
                    const accessToken = tokenData.access_token;
                    const newRefreshToken =
                        tokenData.refresh_token || refreshToken;

                    if (!accessToken) {
                        throw new Error("Access token tidak ditemukan.");
                    }

                    setAuthStorage({
                        token: accessToken,
                        refreshToken: newRefreshToken,
                    });

                    originalRequest.headers = originalRequest.headers || {};
                    originalRequest.headers.Authorization = `Bearer ${accessToken}`;

                    return api(originalRequest);
                } catch (refreshError) {
                    clearAuthStorage();
                    redirectToLogin();
                    return Promise.reject(refreshError);
                }
            }

            clearAuthStorage();
            redirectToLogin();
        }

        return Promise.reject(error);
    },
);

export async function getProfile() {
    const response = await api.get("/profile");

    return response.data;
}

export async function createAdminSession() {
    const token = getToken();

    const response = await axios.post(
        "/admin/session",
        {},
        {
            headers: {
                Accept: "application/json",
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": getCsrfToken(),
                ...(token ? { Authorization: `Bearer ${token}` } : {}),
            },
        },
    );

    return response.data;
}

export default api;
