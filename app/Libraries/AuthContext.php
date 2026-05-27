<?php

namespace App\Libraries;

/**
 * Tiny static holder for the currently authenticated user.
 * Set by the JwtAuth filter, read by controllers.
 *
 * Kept intentionally simple - no DI gymnastics needed here.
 */
class AuthContext
{
    private static ?int $userId = null;
    private static array $payload = [];

    public static function set(int $userId, array $payload): void
    {
        self::$userId  = $userId;
        self::$payload = $payload;
    }

    public static function userId(): ?int
    {
        return self::$userId;
    }

    public static function payload(): array
    {
        return self::$payload;
    }

    public static function clear(): void
    {
        self::$userId  = null;
        self::$payload = [];
    }
}
