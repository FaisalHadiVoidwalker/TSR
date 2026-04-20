import axios from "axios";

export const TOKEN_KEY = "token";

function canUseLocalStorage() {
    return (
        typeof window !== "undefined" &&
        typeof window.localStorage !== "undefined"
    );
}

const api = axios.create({
    baseURL: import.meta.env.VITE_API_BASE_URL || "http://127.0.0.1:8000/api",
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

export function setToken(token) {
    if (!canUseLocalStorage()) {
        return;
    }

    window.localStorage.setItem(TOKEN_KEY, token);
}

export function clearToken() {
    if (!canUseLocalStorage()) {
        return;
    }

    window.localStorage.removeItem(TOKEN_KEY);
}

api.interceptors.request.use(
    (config) => {
        const token = localStorage.getItem("token");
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
    (error) => {
        if (error.response?.status === 401) {
            clearToken();

            if (
                typeof window !== "undefined" &&
                window.location.pathname !== "/login"
            ) {
                window.location.assign("/login");
            }
        }

        return Promise.reject(error);
    },
);

export async function getProfile() {
    const response = await api.get("/profile");

    return response.data;
}

export async function exampleProfileRequest() {
    const profile = await getProfile();

    console.log("Profile response:", profile);

    return profile;
}

export default api;
