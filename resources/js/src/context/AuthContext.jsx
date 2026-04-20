import {
    createContext,
    useCallback,
    useContext,
    useEffect,
    useMemo,
    useState,
} from "react";
import { useNavigate } from "react-router-dom";
import api, {
    clearAuthStorage,
    getProfile,
    getStoredUser,
    getToken,
    setAuthStorage,
    setStoredUser,
} from "../services/api";

const AuthContext = createContext(null);

function extractUser(responseData) {
    return responseData?.user || responseData?.data?.user || null;
}

function extractTokenPair(responseData) {
    const tokenPayload = responseData?.token;

    if (typeof tokenPayload === "string") {
        return {
            token: tokenPayload,
            refreshToken: responseData?.refresh_token || "",
        };
    }

    return {
        token: tokenPayload?.access_token || responseData?.access_token || "",
        refreshToken:
            tokenPayload?.refresh_token || responseData?.refresh_token || "",
    };
}

function normalizeRegisterArgs(
    firstArg,
    email,
    password,
    passwordConfirmation,
    role = "customer",
) {
    if (typeof firstArg === "object" && firstArg !== null) {
        return {
            name: firstArg.name || "",
            email: firstArg.email || "",
            password: firstArg.password || "",
            passwordConfirmation:
                firstArg.passwordConfirmation ||
                firstArg.password_confirmation ||
                "",
            role: firstArg.role || "customer",
        };
    }

    return {
        name: firstArg || "",
        email,
        password,
        passwordConfirmation,
        role,
    };
}

function getApiErrorMessage(error, fallbackMessage) {
    const errors = error.response?.data?.errors;

    if (errors) {
        const firstError = Object.values(errors)?.[0]?.[0];

        if (firstError) {
            return firstError;
        }
    }

    return error.response?.data?.message || error.message || fallbackMessage;
}

export function AuthProvider({ children }) {
    const navigate = useNavigate();
    const [user, setUser] = useState(() => getStoredUser());
    const [token, setToken] = useState(() => getToken());
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState(null);

    const saveSession = useCallback((tokenPair, userData = null) => {
        if (!tokenPair.token) {
            throw new Error("Token tidak ditemukan pada response API.");
        }

        setAuthStorage({
            token: tokenPair.token,
            refreshToken: tokenPair.refreshToken,
            user: userData,
        });

        setToken(tokenPair.token);
        setUser(userData);
    }, []);

    const resetSession = useCallback(() => {
        clearAuthStorage();
        setToken(null);
        setUser(null);
    }, []);

    const refreshUser = useCallback(async () => {
        const profile = await getProfile();
        const profileUser = extractUser(profile);

        setUser(profileUser);
        setStoredUser(profileUser);

        return profileUser;
    }, []);

    const login = useCallback(
        async (email, password) => {
            setError(null);

            try {
                const response = await api.post("/login", {
                    email,
                    password,
                });
                const tokenPair = extractTokenPair(response.data);
                const responseUser = extractUser(response.data);

                saveSession(tokenPair, responseUser);

                if (!responseUser) {
                    await refreshUser();
                }

                return { success: true, user: responseUser };
            } catch (loginError) {
                const message = getApiErrorMessage(
                    loginError,
                    "Login gagal.",
                );

                setError(message);
                return { success: false, error: message };
            }
        },
        [refreshUser, saveSession],
    );

    const register = useCallback(
        async (...args) => {
            setError(null);

            const form = normalizeRegisterArgs(...args);

            try {
                const response = await api.post("/register", {
                    name: form.name,
                    email: form.email,
                    password: form.password,
                    password_confirmation: form.passwordConfirmation,
                    role: form.role,
                });
                const tokenPair = extractTokenPair(response.data);
                const responseUser = extractUser(response.data);

                saveSession(tokenPair, responseUser);

                if (!responseUser) {
                    await refreshUser();
                }

                return { success: true, user: responseUser };
            } catch (registerError) {
                const message = getApiErrorMessage(
                    registerError,
                    "Register gagal.",
                );

                setError(message);
                return { success: false, error: message };
            }
        },
        [refreshUser, saveSession],
    );

    const acceptOAuthSession = useCallback(
        async ({ token: oauthToken, refreshToken, user: oauthUser = null }) => {
            setError(null);

            try {
                saveSession(
                    {
                        token: oauthToken,
                        refreshToken: refreshToken || "",
                    },
                    oauthUser,
                );

                const profileUser = oauthUser || (await refreshUser());

                return { success: true, user: profileUser };
            } catch (oauthError) {
                resetSession();

                const message = getApiErrorMessage(
                    oauthError,
                    "Login Google gagal.",
                );

                setError(message);
                return { success: false, error: message };
            }
        },
        [refreshUser, resetSession, saveSession],
    );

    const logout = useCallback(() => {
        resetSession();
        navigate("/login", { replace: true });
    }, [navigate, resetSession]);

    const hasRole = useCallback(
        (roles) => {
            if (!user) {
                return false;
            }

            const allowedRoles = Array.isArray(roles) ? roles : [roles];

            return allowedRoles.includes(user.role);
        },
        [user],
    );

    useEffect(() => {
        let ignore = false;

        async function initializeAuth() {
            const storedToken = getToken();

            if (!storedToken) {
                resetSession();
                setLoading(false);
                return;
            }

            setToken(storedToken);

            try {
                await refreshUser();
            } catch {
                if (!ignore) {
                    resetSession();

                    if (
                        !["/login", "/register"].includes(
                            window.location.pathname,
                        )
                    ) {
                        navigate("/login", { replace: true });
                    }
                }
            } finally {
                if (!ignore) {
                    setLoading(false);
                }
            }
        }

        initializeAuth();

        return () => {
            ignore = true;
        };
    }, [navigate, refreshUser, resetSession]);

    const value = useMemo(
        () => ({
            user,
            token,
            loading,
            error,
            authError: error,
            isAuthenticated: Boolean(token && user),
            login,
            register,
            logout,
            refreshUser,
            acceptOAuthSession,
            hasRole,
        }),
        [
            acceptOAuthSession,
            error,
            hasRole,
            loading,
            login,
            logout,
            refreshUser,
            register,
            token,
            user,
        ],
    );

    return (
        <AuthContext.Provider value={value}>{children}</AuthContext.Provider>
    );
}

export function useAuth() {
    const context = useContext(AuthContext);

    if (!context) {
        throw new Error("useAuth harus digunakan di dalam AuthProvider.");
    }

    return context;
}
