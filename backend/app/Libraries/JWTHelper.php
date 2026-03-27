<?php

namespace App\Libraries;

use Config\JWT as JWTConfig;

/**
 * Minimal JWT implementation (HS256) — no external dependency needed.
 * For production, use firebase/php-jwt or lcobucci/jwt.
 */
class JWTHelper
{
    private static function config(): JWTConfig
    {
        return new JWTConfig();
    }

    // Base64Url encode
    private static function base64UrlEncode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    // Base64Url decode
    private static function base64UrlDecode(string $data): string
    {
        return base64_decode(strtr($data, '-_', '+/') . str_repeat('=', 3 - (3 + strlen($data)) % 4));
    }

    /** Generate a JWT token for a given user payload */
    public static function encode(array $payload): string
    {
        $config = self::config();

        $header = self::base64UrlEncode(json_encode(['typ' => 'JWT', 'alg' => $config->algorithm]));

        $payload['iat'] = time();
        $payload['exp'] = time() + $config->ttl;

        $body      = self::base64UrlEncode(json_encode($payload));
        $signature = self::base64UrlEncode(hash_hmac('sha256', "$header.$body", $config->secretKey, true));

        return "$header.$body.$signature";
    }

    /** Decode and verify a JWT token. Returns payload array or null on failure. */
    public static function decode(string $token): ?array
    {
        $parts = explode('.', $token);
        if (count($parts) !== 3) return null;

        [$header, $body, $signature] = $parts;

        $config           = self::config();
        $expectedSig      = self::base64UrlEncode(hash_hmac('sha256', "$header.$body", $config->secretKey, true));

        // Constant-time comparison to prevent timing attacks
        if (!hash_equals($expectedSig, $signature)) return null;

        $payload = json_decode(self::base64UrlDecode($body), true);

        if (!$payload || $payload['exp'] < time()) return null;

        return $payload;
    }
}
