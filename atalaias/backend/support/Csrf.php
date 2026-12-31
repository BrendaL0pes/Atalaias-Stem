<?php

declare(strict_types=1);

namespace Atalaia\Support;

final class Csrf
{
    private const SESSION_KEY = '_csrf_token';

    public static function token(): string
    {
        $existing = Session::get(self::SESSION_KEY);
        if (is_string($existing) && strlen($existing) >= 32) {
            return $existing;
        }

        $token = bin2hex(random_bytes(32));
        Session::set(self::SESSION_KEY, $token);
        return $token;
    }

    public static function verify(?string $providedToken): bool
    {
        $stored = Session::get(self::SESSION_KEY);
        if (!is_string($stored) || $stored === '' || !is_string($providedToken) || $providedToken === '') {
            return false;
        }

        return hash_equals($stored, $providedToken);
    }

    public static function requireValid(?string $providedToken = null): void
    {
        $token = $providedToken ?? Request::header('X-CSRF-Token');
        if (!self::verify($token)) {
            Response::error('Token CSRF inválido ou ausente.', 403);
            exit;
        }
    }
}
