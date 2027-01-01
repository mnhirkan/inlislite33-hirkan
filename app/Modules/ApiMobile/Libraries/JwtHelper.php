<?php

namespace ApiMobile\Libraries;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class JwtHelper
{
    private static ?string $secretKey = null;
    private static string $algorithm = 'HS256';
    private static int $accessTtl = 30 * 24 * 3600;
    private static int $refreshTtl = 90 * 24 * 3600;

    /**
     * Kunci signing diambil dari env JWT_SECRET; bila kosong dipakai berkas
     * writable/jwt.key (dibuat otomatis, chmod 0600) agar rahasia tidak pernah
     * berada di dalam source code.
     */
    private static function secretKey(): string
    {
        if (self::$secretKey !== null) {
            return self::$secretKey;
        }

        $fromEnv = function_exists('env') ? env('JWT_SECRET') : null;
        if (is_string($fromEnv) && trim($fromEnv) !== '') {
            return self::$secretKey = trim($fromEnv);
        }

        $file = (defined('WRITEPATH') ? WRITEPATH : rtrim(sys_get_temp_dir(), '/') . DIRECTORY_SEPARATOR) . 'jwt.key';

        if (is_file($file)) {
            $existing = trim((string) file_get_contents($file));
            if ($existing !== '') {
                return self::$secretKey = $existing;
            }
        }

        $generated = bin2hex(random_bytes(48));
        if (@file_put_contents($file, $generated, LOCK_EX) === false) {
            throw new \RuntimeException(
                'JWT_SECRET belum di-set di .env dan writable/jwt.key tidak dapat dibuat. '
                . 'Tetapkan JWT_SECRET pada environment aplikasi.'
            );
        }
        @chmod($file, 0600);

        return self::$secretKey = $generated;
    }

    public static function generateAccessToken(array $payload): string
    {
        $issuedAt = time();
        $payload['iat'] = $issuedAt;
        $payload['exp'] = $issuedAt + self::$accessTtl;
        $payload['type'] = 'access';
        return JWT::encode($payload, self::secretKey(), self::$algorithm);
    }

    public static function generateRefreshToken(array $payload): string
    {
        $issuedAt = time();
        $payload['iat'] = $issuedAt;
        $payload['exp'] = $issuedAt + self::$refreshTtl;
        $payload['type'] = 'refresh';
        return JWT::encode($payload, self::secretKey(), self::$algorithm);
    }

    public static function decodeToken(string $token): ?object
    {
        try {
            return JWT::decode($token, new Key(self::secretKey(), self::$algorithm));
        } catch (\Exception $e) {
            return null;
        }
    }

    public static function getSecretKey(): string
    {
        return self::secretKey();
    }
}
