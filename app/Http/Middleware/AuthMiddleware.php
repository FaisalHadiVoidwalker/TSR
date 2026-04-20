<?php

namespace App\Http\Middleware;

use App\Models\User;
use App\Services\JwtService;
use Closure;
use Firebase\JWT\ExpiredException;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class AuthMiddleware
{
    public function __construct(private readonly JwtService $jwtService) {}

    /**
     * Validate Authorization: Bearer <jwt> before entering protected routes.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->bearerToken();

        if (! $token) {
            return response()->json([
                'message' => 'Token tidak ditemukan. Gunakan header Authorization: Bearer <token>.',
            ], Response::HTTP_UNAUTHORIZED);
        }

        try {
            $payload = $this->jwtService->decode($token);
            $user = User::find($payload->sub ?? null);

            if (! $user) {
                return response()->json([
                    'message' => 'User pada token tidak ditemukan.',
                ], Response::HTTP_UNAUTHORIZED);
            }

            $request->setUserResolver(fn (): User => $user);
            $request->attributes->set('jwt_payload', $payload);

            return $next($request);
        } catch (ExpiredException) {
            return response()->json([
                'message' => 'Token sudah expired. Silakan login ulang.',
            ], Response::HTTP_UNAUTHORIZED);
        } catch (Throwable) {
            return response()->json([
                'message' => 'Token tidak valid.',
            ], Response::HTTP_UNAUTHORIZED);
        }
    }
}
