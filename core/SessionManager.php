<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Pengelola sesi PHP yang aman, CSRF token, flash message, dan middleware guard role.
 */
final class SessionManager
{
    private const AUTH_KEY = 'futsal_uin_auth_user';
    private const CSRF_KEY = 'futsal_uin_csrf_token';
    private const FLASH_KEY = 'futsal_uin_flash';

    public static function start(bool $rememberMe = false): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }
        if (headers_sent()) {
            return;
        }

        $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');

        $lifetime = $rememberMe ? 60 * 60 * 24 * 14 : 0;

        session_set_cookie_params([
            'lifetime' => $lifetime,
            'path' => '/',
            'secure' => $isHttps,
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

        $_SESSION[self::AUTH_KEY] = [
            'id_akun' => (int) ($user['id_akun'] ?? 0),
            'nama' => (string) ($user['nama'] ?? ''),
            'username' => (string) ($user['username'] ?? ''),
            'email' => (string) ($user['email'] ?? ''),
            'role' => (string) ($user['role'] ?? 'penyewa'),
            'hak_akses' => $user['hak_akses'] ?? null,
            'no_hp' => $user['no_hp'] ?? null,
            'logged_in_at' => date('Y-m-d H:i:s'),
        ];

        if ((string) ($user['role'] ?? '') === 'penyewa') {
            $_SESSION['active_penyewa_id'] = (int) ($user['id_akun'] ?? 0);
        }
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function getAuthUser(): ?array
    {
        self::start();
        $user = $_SESSION[self::AUTH_KEY] ?? null;
        return is_array($user) && isset($user['id_akun'], $user['role']) ? $user : null;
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
            $_SESSION[self::CSRF_KEY] = bin2hex(random_bytes(32));
        }
        return $_SESSION[self::CSRF_KEY];
    }

    public static function verifyCsrfToken(?string $token): bool
    {
        self::start();
        $stored = $_SESSION[self::CSRF_KEY] ?? '';
        if (!is_string($stored) || $stored === '' || !is_string($token) || $token === '') {
            return false;
        }
        return hash_equals($stored, $token);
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
        if (!headers_sent() && session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }
    }
}
