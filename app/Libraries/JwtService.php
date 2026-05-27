<?php

namespace App\Libraries;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Firebase\JWT\ExpiredException;
use Exception;

/**
 * Thin wrapper around firebase/php-jwt so the rest of the app
 * doesn't need to know about the underlying lib.
 */
class JwtService
{
    private string $secret;
    private string $algo;
    private int $ttl;
    private string $issuer;

    public function __construct()
    {
        // env() returns null when key not set, so we fall back to safe defaults
        $this->secret = (string) (env('jwt.secret') ?: 'change-this-in-env');
        $this->algo   = (string) (env('jwt.algo')   ?: 'HS256');
        $this->ttl    = (int)    (env('jwt.ttl')    ?: 86400);
        $this->issuer = (string) (env('jwt.issuer') ?: 'ci4-books');
    }

    /**
     * Generate token for a given user id (with optional extra claims).
     */
    public function issue(int $userId, array $extra = []): array
    {
        $now = time();
        $exp = $now + $this->ttl;

        $payload = array_merge([
            'iss' => $this->issuer,
            'iat' => $now,
            'exp' => $exp,
            'sub' => $userId,
        ], $extra);

        $token = JWT::encode($payload, $this->secret, $this->algo);

        return [
            'token'      => $token,
            'expires_in' => $this->ttl,
            'expires_at' => date('Y-m-d H:i:s', $exp),
        ];
    }

    /**
     * Validate & decode token. Returns payload as array.
     * Throws on invalid/expired token.
     */
    public function decode(string $token): array
    {
        try {
            $decoded = JWT::decode($token, new Key($this->secret, $this->algo));
            return (array) $decoded;
        } catch (ExpiredException $e) {
            throw new Exception('Token expired', 401);
        } catch (Exception $e) {
            throw new Exception('Invalid token', 401);
        }
    }

    /**
     * Pull "Bearer xxx" out of the Authorization header.
     */
    public function extractFromHeader(?string $authHeader): ?string
    {
        if (! $authHeader) {
            return null;
        }
        if (preg_match('/^Bearer\s+(.+)$/i', trim($authHeader), $m)) {
            return $m[1];
        }
        return null;
    }
}
