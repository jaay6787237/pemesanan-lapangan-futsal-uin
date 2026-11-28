<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Pengelola sesi PHP yang aman, CSRF token, flash message, dan middleware guard role.
 */
final class SessionManager
{
    private const AUTH_KEY = 'futsal_uin_auth_user';
    private const AUTH_COOKIE = 'futsal_uin_auth_token';
    private const CSRF_KEY = 'futsal_uin_csrf_token';
    private const CSRF_COOKIE = 'futsal_uin_csrf_token';
    private const FLASH_KEY = 'futsal_uin_flash';

    private static function isHttps(): bool
    {
        return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    }

    private static function getSigningSecret(): string
    {
        $appSecret = getenv('APP_SECRET') ?: ($_ENV['APP_SECRET'] ?? ($_SERVER['APP_SECRET'] ?? ''));
        if (is_string($appSecret) && $appSecret !== '') {
            return hash('sha256', $appSecret);
        }
        $dbUrl = getenv('DATABASE_URL') ?: ($_ENV['DATABASE_URL'] ?? ($_SERVER['DATABASE_URL'] ?? ''));
        if (is_string($dbUrl) && $dbUrl !== '') {
            return hash('sha256', 'futsal-uin:' . $dbUrl);
        }
        return hash('sha256', 'futsal-uin-raden-intan-serverless-2026:' . dirname(__DIR__));
    }

    /**
     * @param array<string, mixed> $payload
     */
    private static function signPayload(array $payload): string
    {
        $json = json_encode($payload, JSON_UNESCAPED_UNICODE);
        if ($json === false) {
            return '';
        }
        $encoded = rtrim(strtr(base64_encode($json), '+/', '-_'), '=');
        $sig = hash_hmac('sha256', $encoded, self::getSigningSecret());
        return $encoded . '.' . $sig;
    }

    /**
     * @return array<string, mixed>|null
     */
    private static function verifySignedPayload(string $token): ?array
    {
        if (!str_contains($token, '.')) {
            return null;
        }
        [$encoded, $sig] = explode('.', $token, 2);
        if ($encoded === '' || $sig === '') {
            return null;
        }
        $expected = hash_hmac('sha256', $encoded, self::getSigningSecret());
        if (!hash_equals($expected, $sig)) {
            return null;
        }
        $padded = strtr($encoded, '-_', '+/');
        $mod = strlen($padded) % 4;
        if ($mod > 0) {
            $padded .= str_repeat('=', 4 - $mod);
        }
        $raw = base64_decode($padded, true);
        if ($raw === false) {
            return null;
        }
        $decoded = json_decode($raw, true);
        if (!is_array($decoded)) {
            return null;
        }
        if (isset($decoded['exp']) && (int) $decoded['exp'] < time()) {
            return null;
        }
        return $decoded;
    }

    public static function start(bool $rememberMe = false): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }
        if (headers_sent()) {
            return;
        }

        $lifetime = $rememberMe ? 60 * 60 * 24 * 14 : 0;

        session_set_cookie_params([
            'lifetime' => $lifetime,
            'path' => '/',
            'secure' => self::isHttps(),
            'httponly' => true,
            'samesite' => 'Lax',
        ]);

        session_start();
    }

    /**
     * @param array<string, mixed> $user
     */
    public static function loginUser(array $user, bool $rememberMe = false): void
    {
        self::start($rememberMe);

        if (!headers_sent() && session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
            if ($rememberMe) {
                $params = session_get_cookie_params();
                setcookie(
                    session_name(),
                    session_id(),
                    [
                        'expires' => time() + (60 * 60 * 24 * 14),
                        'path' => $params['path'] ?: '/',
                        'secure' => (bool) $params['secure'],
                        'httponly' => true,
                        'samesite' => 'Lax',
                    ]
                );
            }
        }

        $sessionUser = [
            'id_akun' => (int) ($user['id_akun'] ?? 0),
            'nama' => (string) ($user['nama'] ?? ''),
            'username' => (string) ($user['username'] ?? ''),
            'email' => (string) ($user['email'] ?? ''),
            'role' => (string) ($user['role'] ?? 'penyewa'),
            'hak_akses' => $user['hak_akses'] ?? null,
            'no_hp' => $user['no_hp'] ?? null,
            'logged_in_at' => date('Y-m-d H:i:s'),
        ];

        $_SESSION[self::AUTH_KEY] = $sessionUser;

        if ((string) ($user['role'] ?? '') === 'penyewa') {
            $_SESSION['active_penyewa_id'] = (int) ($user['id_akun'] ?? 0);
        }

        if (!headers_sent()) {
            $exp = time() + ($rememberMe ? 60 * 60 * 24 * 14 : 60 * 60 * 12);
            $signed = self::signPayload(array_merge($sessionUser, ['exp' => $exp]));
            if ($signed !== '') {
                setcookie(self::AUTH_COOKIE, $signed, [
                    'expires' => $rememberMe ? $exp : 0,
                    'path' => '/',
                    'secure' => self::isHttps(),
                    'httponly' => true,
                    'samesite' => 'Lax',
                ]);
            }
        }
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function getAuthUser(): ?array
    {
        self::start();
        $user = $_SESSION[self::AUTH_KEY] ?? null;
        if (is_array($user) && isset($user['id_akun'], $user['role'])) {
            return $user;
        }

        $cookieToken = $_COOKIE[self::AUTH_COOKIE] ?? '';
        if (is_string($cookieToken) && $cookieToken !== '') {
            $verified = self::verifySignedPayload($cookieToken);
            if ($verified !== null && isset($verified['id_akun'], $verified['role'])) {
                unset($verified['exp']);
                $_SESSION[self::AUTH_KEY] = $verified;
                if (($verified['role'] ?? '') === 'penyewa') {
                    $_SESSION['active_penyewa_id'] = (int) $verified['id_akun'];
                }
                return $verified;
            }
        }

        return null;
    }

    public static function isAuthenticated(): bool
    {
        return self::getAuthUser() !== null;
    }

    public static function hasRole(string $role): bool
    {
        $user = self::getAuthUser();
        return $user !== null && ($user['role'] ?? '') === $role;
    }

    public static function requireRole(string $role, string $redirectUrl): array
    {
        $user = self::getAuthUser();
        if ($user === null) {
            self::setFlash('warning', 'Sesi Diperlukan', 'Silakan masuk terlebih dahulu untuk mengakses halaman ini.');
            header('Location: ' . $redirectUrl);
            exit;
        }

        if (($user['role'] ?? '') !== $role) {
            $message = $role === 'admin'
                ? 'Akses ditolak: Akun Anda tidak memiliki hak akses Administrator.'
                : 'Anda sedang masuk sebagai Administrator. Silakan gunakan akun pelanggan untuk portal pelanggan.';
            self::setFlash('error', 'AutentikasiException', $message);
            header('Location: ' . $redirectUrl);
            exit;
        }

        return $user;
    }

    public static function getCsrfToken(): string
    {
        self::start();
        if (empty($_SESSION[self::CSRF_KEY]) || !is_string($_SESSION[self::CSRF_KEY])) {
            $cookieVal = $_COOKIE[self::CSRF_COOKIE] ?? '';
            $verified = is_string($cookieVal) ? self::verifySignedPayload($cookieVal) : null;
            if ($verified !== null && !empty($verified['csrf']) && is_string($verified['csrf'])) {
                $_SESSION[self::CSRF_KEY] = $verified['csrf'];
            } else {
                $_SESSION[self::CSRF_KEY] = bin2hex(random_bytes(32));
            }
        }

        if (!headers_sent()) {
            $signedCsrf = self::signPayload([
                'csrf' => $_SESSION[self::CSRF_KEY],
                'exp' => time() + (60 * 60 * 12),
            ]);
            if ($signedCsrf !== '') {
                setcookie(self::CSRF_COOKIE, $signedCsrf, [
                    'expires' => 0,
                    'path' => '/',
                    'secure' => self::isHttps(),
                    'httponly' => true,
                    'samesite' => 'Lax',
                ]);
            }
        }

        return $_SESSION[self::CSRF_KEY];
    }

    public static function verifyCsrfToken(?string $token): bool
    {
        self::start();
        if (!is_string($token) || $token === '') {
            return false;
        }

        $stored = $_SESSION[self::CSRF_KEY] ?? '';
        if (is_string($stored) && $stored !== '' && hash_equals($stored, $token)) {
            return true;
        }

        $cookieVal = $_COOKIE[self::CSRF_COOKIE] ?? '';
        if (is_string($cookieVal) && $cookieVal !== '') {
            $verified = self::verifySignedPayload($cookieVal);
            if ($verified !== null && !empty($verified['csrf']) && is_string($verified['csrf'])) {
                return hash_equals($verified['csrf'], $token);
            }
        }

        return false;
    }

    public static function setFlash(string $type, string $title, string $message): void
    {
        self::start();
        $_SESSION[self::FLASH_KEY] = [
            'type' => $type,
            'title' => $title,
            'message' => $message,
        ];
    }

    /**
     * @return array{type: string, title: string, message: string}|null
     */
    public static function consumeFlash(): ?array
    {
        self::start();
        $flash = $_SESSION[self::FLASH_KEY] ?? null;
        unset($_SESSION[self::FLASH_KEY]);
        return is_array($flash) ? $flash : null;
    }

    public static function logout(): void
    {
        self::start();
        unset($_SESSION[self::AUTH_KEY], $_SESSION['active_penyewa_id']);
        if (!headers_sent()) {
            setcookie(self::AUTH_COOKIE, '', [
                'expires' => time() - 3600,
                'path' => '/',
                'secure' => self::isHttps(),
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
            if (session_status() === PHP_SESSION_ACTIVE) {
                session_regenerate_id(true);
            }
        }
    }
}
