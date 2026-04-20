import {
    createContext,
    useCallback,
    useContext,
    useEffect,
    useMemo,
    useState,
} from "react";
import { useNavigate } from "react-router-dom";
import api, { clearToken, getProfile, getToken, setToken } from "../services/api";

const AuthContext = createContext(null);

function extractToken(responseData) {
    return responseData?.token?.access_token || responseData?.access_token || responseData?.token;
}

function extractUser(responseData) {
    return responseData?.user || responseData?.data?.user || null;
}

export function AuthProvider({ children }) {
    const navigate = useNavigate();
    const [user, setUser] = useState(null);
    const [token, setTokenState] = useState(() => getToken());
    const [loading, setLoading] = useState(true);
    const [authError, setAuthError] = useState(null);

    const saveAuthSession = useCallback((newToken, newUser) => {
        setToken(newToken);
        setTokenState(newToken);
        setUser(newUser);
    }, []);

    const resetAuthSession = useCallback(() => {
        clearToken();
        setTokenState(null);
        setUser(null);
    }, []);

    const fetchAuthenticatedUser = useCallback(async () => {
        const profile = await getProfile();
        const profileUser = extractUser(profile);

        setUser(profileUser);

        return profileUser;
    }, []);

    const login = useCallback(
        async (email, password) => {
            setAuthError(null);

            try {
                const response = await api.post("/login", {
                    email,
                    password,
                });

                const responseToken = extractToken(response.data);

                if (!responseToken) {
                    throw new Error("Token tidak ditemukan pada response login.");
                }

                setToken(responseToken);
                setTokenState(responseToken);

                const responseUser = extractUser(response.data) || (await fetchAuthenticatedUser());
                setUser(responseUser);

                navigate("/dashboard", { replace: true });

                return response.data;
            } catch (error) {
                const message =
                    error.response?.data?.message ||
                    error.response?.data?.email?.[0] ||
                    error.message ||
                    "Login gagal.";

                setAuthError(message);
                throw error;
            }
        },
        [fetchAuthenticatedUser, navigate],
    );

    const register = useCallback(
        async ({ email, password, passwordConfirmation, name, role }) => {
            setAuthError(null);

            try {
                const response = await api.post("/register", {
                    name,
                    email,
                    password,
                    password_confirmation: passwordConfirmation,
                    role,
                });

                const responseToken = extractToken(response.data);

                if (responseToken) {
                    const responseUser = extractUser(response.data);
                    saveAuthSession(responseToken, responseUser);
                    navigate("/dashboard", { replace: true });
                }

                return response.data;
            } catch (error) {
                const message =
                    error.response?.data?.message ||
                    Object.values(error.response?.data?.errors || {})?.[0]?.[0] ||
                    error.message ||
                    "Register gagal.";

                setAuthError(message);
                throw error;
            }
        },
        [navigate, saveAuthSession],
    );

    const logout = useCallback(() => {
        resetAuthSession();
        navigate("/login", { replace: true });
    }, [navigate, resetAuthSession]);

    useEffect(() => {
        let ignore = false;

        async function initializeAuth() {
            const storedToken = getToken();

            if (!storedToken) {
                setLoading(false);
                return;
            }

            try {
                setTokenState(storedToken);
                const profileUser = await fetchAuthenticatedUser();

                if (!ignore) {
                    setUser(profileUser);
                }
            } catch (error) {
                if (!ignore) {
                    resetAuthSession();

                    if (error.response?.status === 401) {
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
    }, [fetchAuthenticatedUser, navigate, resetAuthSession]);

    const value = useMemo(
        () => ({
            user,
            token,
            loading,
            authError,
            isAuthenticated: Boolean(token && user),
            login,
            register,
            logout,
            refreshUser: fetchAuthenticatedUser,
        }),
        [authError, fetchAuthenticatedUser, loading, login, logout, register, token, user],
    );

    return <AuthContext.Provider value={value}>{children}</AuthContext.Provider>;
}

export function useAuth() {
    const context = useContext(AuthContext);

    if (!context) {
        throw new Error("useAuth harus digunakan di dalam AuthProvider.");
    }

    return context;
}

export default AuthContext;
