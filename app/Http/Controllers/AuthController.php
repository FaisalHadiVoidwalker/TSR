<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\JwtService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Laravel\Socialite\Facades\Socialite;
use Symfony\Component\HttpFoundation\RedirectResponse as SymfonyRedirectResponse;

class AuthController extends Controller
{
    public function __construct(private readonly JwtService $jwtService) {}

    /**
     * Display the legacy Laravel session login for the admin panel.
     */
    public function showAdminLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            $user = Auth::user();

            if ($user?->role === User::ROLE_ADMIN) {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->route('dashboard');
        }

        return view('auth.admin-login');
    }

    /**
     * Register a database-backed user.
     */
    public function register(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'email:rfc', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['nullable', Rule::in([User::ROLE_AGEN, User::ROLE_CUSTOMER])],
        ]);

        $user = User::create([
            'name' => $validated['name'] ?? Str::before($validated['email'], '@'),
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'] ?? User::ROLE_CUSTOMER,
        ]);

        return response()->json([
            'message' => 'Register berhasil.',
            'user' => $user,
            'token' => $this->jwtService->issueToken($user),
        ], 201);
    }

    /**
     * Login with email and password stored in MySQL.
     *
     * @throws ValidationException
     */
    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Email atau password salah.'],
            ]);
        }

        return response()->json([
            'message' => 'Login berhasil.',
            'user' => $user,
            'token' => $this->jwtService->issueToken($user),
        ]);
    }

    /**
     * Refresh access token menggunakan refresh token.
     */
    public function refresh(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'refresh_token' => ['required', 'string'],
        ]);

        $tokens = $this->jwtService->refreshAccessToken($validated['refresh_token']);

        if (! $tokens) {
            return response()->json([
                'message' => 'Refresh token tidak valid atau sudah expired.',
            ], 401);
        }

        return response()->json([
            'message' => 'Token berhasil direfresh.',
            'token' => $tokens,
        ]);
    }

    /**
     * Return authenticated user data from a valid JWT.
     */
    public function profile(Request $request): JsonResponse
    {
        return response()->json([
            'user' => $request->user(),
        ]);
    }

    /**
     * Bridge JWT login into the existing Laravel admin web session.
     */
    public function createAdminSession(Request $request): JsonResponse
    {
        $token = $request->bearerToken();

        if (! $token) {
            return response()->json([
                'message' => 'Token tidak ditemukan. Login ulang sebagai admin.',
            ], 401);
        }

        try {
            $payload = $this->jwtService->decode($token);
        } catch (\Throwable) {
            return response()->json([
                'message' => 'Token admin tidak valid atau sudah expired.',
            ], 401);
        }

        $user = User::find($payload->sub ?? null);

        if (! $user) {
            return response()->json([
                'message' => 'User admin tidak ditemukan.',
            ], 401);
        }

        if ($user->role !== User::ROLE_ADMIN) {
            return response()->json([
                'message' => 'Akses ditolak. Hanya admin yang boleh membuka panel admin.',
            ], 403);
        }

        Auth::guard('web')->login($user);
        $request->session()->regenerate();

        return response()->json([
            'message' => 'Session admin aktif.',
            'redirect_url' => route('admin.dashboard'),
        ]);
    }

    /**
     * Redirect browser/client to Google OAuth consent screen.
     */
    public function redirectToGoogle(): RedirectResponse|SymfonyRedirectResponse
    {
        return Socialite::driver('google')
            ->stateless()
            ->redirect();
    }

    /**
     * Handle Google OAuth callback, create user if needed, then issue JWT.
     */
    public function handleGoogleCallback(Request $request): JsonResponse|RedirectResponse
    {
        $googleUser = Socialite::driver('google')
            ->stateless()
            ->user();

        $email = $googleUser->getEmail();

        if (! $email) {
            if (! $request->expectsJson() && $request->isMethod('get')) {
                return redirect()->to('/login?'.http_build_query([
                    'oauth_error' => 'Google account tidak mengirim email.',
                ]));
            }

            return response()->json([
                'message' => 'Google account tidak mengirim email.',
            ], 422);
        }

        $user = User::firstOrNew(['email' => $email]);

        if (! $user->exists) {
            $user->password = Hash::make(Str::random(40));
            $user->role = User::ROLE_CUSTOMER;
        }

        $user->name = $googleUser->getName() ?: Str::before($email, '@');
        $user->google_id = $googleUser->getId();
        if (! $user->email_verified_at) {
            $user->email_verified_at = now();
        }
        $user->save();

        $token = $this->jwtService->issueToken($user);

        $responseData = [
            'message' => 'Login Google berhasil.',
            'user' => $user,
            'token' => $token,
        ];

        if ($request->expectsJson() || $request->isMethod('post')) {
            return response()->json($responseData);
        }

        return redirect()->to('/login?'.http_build_query([
            'oauth' => 'google',
            'token' => $token['access_token'],
            'refresh_token' => $token['refresh_token'],
        ]));
    }

    public function adminArea(Request $request): JsonResponse
    {
        return response()->json([
            'message' => 'Berhasil masuk area admin.',
            'user' => $request->user(),
        ]);
    }

    public function ordersArea(Request $request): JsonResponse
    {
        return response()->json([
            'message' => 'Berhasil masuk area orders untuk admin/agen.',
            'user' => $request->user(),
        ]);
    }

    public function checkoutArea(Request $request): JsonResponse
    {
        return response()->json([
            'message' => 'Berhasil masuk area checkout customer.',
            'user' => $request->user(),
        ]);
    }
}
