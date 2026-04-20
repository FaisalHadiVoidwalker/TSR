<?php

namespace App\Services;

use App\Models\RefreshToken;
use App\Models\User;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use RuntimeException;
use stdClass;

class JwtService
{
    /**
     * Create a signed JWT for the authenticated user.
     *
     * @return array{access_token: string, refresh_token: string, token_type: string, expires_in: int, expires_at: string}
     */
    public function issueToken(User $user): array
    {
        $issuedAt = time();
        $expiresIn = (int) config('auth.jwt_ttl', 3600); // 1 jam
        $expiresAt = $issuedAt + $expiresIn;

        $payload = [
            'iss' => config('app.url'),
            'aud' => config('app.url'),
            'iat' => $issuedAt,
            'nbf' => $issuedAt,
            'exp' => $expiresAt,
            'sub' => $user->getKey(),
            'email' => $user->email,
            'role' => $user->role,
        ];

        $accessToken = JWT::encode($payload, $this->secret(), 'HS256');
        $refreshToken = $this->generateRefreshToken($user);

        return [
            'access_token' => $accessToken,
            'refresh_token' => $refreshToken,
            'token_type' => 'Bearer',
            'expires_in' => $expiresIn,
            'expires_at' => now()->setTimestamp($expiresAt)->toISOString(),
        ];
    }

    /**
     * Generate a refresh token (stored dalam database).
     */
    public function generateRefreshToken(User $user): string
    {
        // Hapus refresh token lama
        RefreshToken::where('user_id', $user->id)->delete();

        $token = bin2hex(random_bytes(32));

        // Simpan ke database
        RefreshToken::create([
            'user_id' => $user->id,
            'token' => hash('sha256', $token),
            'expires_at' => now()->addDays(7), // 7 hari validity
        ]);

        return $token;
    }

    /**
     * Refresh access token menggunakan refresh token.
     */
    public function refreshAccessToken(string $refreshToken): ?array
    {
        $hashedToken = hash('sha256', $refreshToken);
        $tokenRecord = RefreshToken::where('token', $hashedToken)->valid()->first();

        if (!$tokenRecord) {
            return null;
        }

        $user = $tokenRecord->user;
        if (!$user) {
            return null;
        }

        // Hapus old refresh token dan generate yang baru
        $tokenRecord->delete();

        return $this->issueToken($user);
    }

    /**
     * Decode and verify a JWT.
     */
    public function decode(string $token): stdClass
    {
        return JWT::decode($token, new Key($this->secret(), 'HS256'));
    }

    /**
     * Use a stable app secret. Laravel APP_KEY is accepted, including base64 form.
     */
    private function secret(): string
    {
        $secret = (string) config('auth.jwt_secret', config('app.key'));

        if (str_starts_with($secret, 'base64:')) {
            $decoded = base64_decode(substr($secret, 7), true);
            $secret = $decoded !== false ? $decoded : $secret;
        }

        if ($secret === '') {
            throw new RuntimeException('JWT secret is not configured.');
        }

        return $secret;
    }
}
