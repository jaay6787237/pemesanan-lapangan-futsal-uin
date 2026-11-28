<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Config\Database;
use App\Core\SessionManager;
use App\Exceptions\AutentikasiException;
use App\Exceptions\ValidasiInputException;
use App\Models\Admin;
use App\Models\Penyewa;

final class AuthController
{
    public function showLoginPelanggan(): void
    {
        if (SessionManager::hasRole('penyewa')) {
            header('Location: /pelanggan/dashboard');
            exit;
        }

        $pageTitle = 'Sign In Pelanggan — FUTSAL UIN RADEN INTAN';
        $activeAuthMode = 'login_pelanggan';
        $csrfToken = SessionManager::getCsrfToken();
        $flash = SessionManager::consumeFlash();
        $dbStatusLabel = Database::getInstance()->getConnectionStatusLabel();
        $isNeonLive = Database::getInstance()->isNeonConnected();

        require dirname(__DIR__) . '/views/layouts/auth_layout.php';
    }

    public function showRegisterPelanggan(): void
    {
        if (SessionManager::hasRole('penyewa')) {
            header('Location: /pelanggan/dashboard');
            exit;
        }

        $pageTitle = 'Daftar Akun Pelanggan — FUTSAL UIN RADEN INTAN';
        $activeAuthMode = 'register_pelanggan';
        $csrfToken = SessionManager::getCsrfToken();
        $flash = SessionManager::consumeFlash();
        $dbStatusLabel = Database::getInstance()->getConnectionStatusLabel();
        $isNeonLive = Database::getInstance()->isNeonConnected();

        require dirname(__DIR__) . '/views/layouts/auth_layout.php';
    }

    public function showLoginAdmin(): void
    {
        if (SessionManager::hasRole('admin')) {
            header('Location: /admin/dashboard');
            exit;
        }

        $pageTitle = 'Portal Login Admin — FUTSAL UIN RADEN INTAN';
        $activeAuthMode = 'login_admin';
        $csrfToken = SessionManager::getCsrfToken();
        $flash = SessionManager::consumeFlash();
        $dbStatusLabel = Database::getInstance()->getConnectionStatusLabel();
        $isNeonLive = Database::getInstance()->isNeonConnected();

        require dirname(__DIR__) . '/views/layouts/auth_layout.php';
    }

    public function loginPelanggan(): void
    {
        $isJson = $this->wantsJson();
        $payload = $this->readRequestPayload();

        try {
            $this->assertCsrf($payload);

            $username = trim((string) ($payload['username'] ?? ''));
            $password = (string) ($payload['password'] ?? '');
            $remember = !empty($payload['remember']);

            $penyewa = new Penyewa();
            $penyewa->login($username, $password);
            SessionManager::loginUser($penyewa->toSessionArray(), $remember);

            if ($isJson) {
                $this->jsonResponse([
                    'ok' => true,
                    'message' => 'Selamat datang kembali, ' . $penyewa->getNama() . '!',
                    'redirect' => $penyewa->getRedirectPath(),
                ]);
                return;
            }

            SessionManager::setFlash('success', 'Berhasil Masuk', 'Selamat datang kembali, ' . $penyewa->getNama() . '!');
            header('Location: ' . $penyewa->getRedirectPath());
            exit;
        } catch (AutentikasiException | ValidasiInputException $e) {
            if ($isJson) {
                $this->jsonResponse(['ok' => false, 'exception' => 'AutentikasiException', 'message' => $e->getMessage()], 401);
                return;
            }
            SessionManager::setFlash('error', 'AutentikasiException', $e->getMessage());
            header('Location: /login');
            exit;
        }
    }

    public function registerPelanggan(): void
    {
        $isJson = $this->wantsJson();
        $payload = $this->readRequestPayload();

        try {
            $this->assertCsrf($payload);

            $penyewa = new Penyewa();
            $penyewa->setNama((string) ($payload['nama'] ?? ''));
            $penyewa->setUsername((string) ($payload['username'] ?? ''));
            $penyewa->setEmail((string) ($payload['email'] ?? ''));
            $penyewa->setNoHp((string) ($payload['no_hp'] ?? ''));
            $penyewa->setPassword((string) ($payload['password'] ?? ''));
            $confirmPassword = (string) ($payload['confirm_password'] ?? '');

            $penyewa->register($confirmPassword);
            SessionManager::loginUser($penyewa->toSessionArray(), false);

            if ($isJson) {
                $this->jsonResponse([
                    'ok' => true,
                    'message' => 'Pendaftaran akun berhasil! Selamat datang di Futsal UIN Raden Intan.',
                    'redirect' => $penyewa->getRedirectPath(),
                ]);
                return;
            }

            SessionManager::setFlash(
                'success',
                'Registrasi Berhasil',
                'Akun pelanggan @' . $penyewa->getUsername() . ' berhasil dibuat.'
            );
            header('Location: ' . $penyewa->getRedirectPath());
            exit;
        } catch (ValidasiInputException | AutentikasiException $e) {
            if ($isJson) {
                $this->jsonResponse(['ok' => false, 'exception' => 'ValidasiInputException', 'message' => $e->getMessage()], 422);
                return;
            }
            SessionManager::setFlash('error', 'ValidasiInputException', $e->getMessage());
            header('Location: /register');
            exit;
        }
    }

    public function loginAdmin(): void
    {
        $isJson = $this->wantsJson();
        $payload = $this->readRequestPayload();

        try {
            $this->assertCsrf($payload);

            $username = trim((string) ($payload['username'] ?? ''));
            $password = (string) ($payload['password'] ?? '');
            $remember = !empty($payload['remember']);

            $admin = new Admin();
            $admin->login($username, $password);
            $admin->verifikasiAksesAdmin();
            SessionManager::loginUser($admin->toSessionArray(), $remember);

            if ($isJson) {
                $this->jsonResponse([
                    'ok' => true,
                    'message' => 'Akses Administrator diverifikasi. Selamat datang, ' . $admin->getNama() . '.',
                    'redirect' => $admin->getRedirectPath(),
                ]);
                return;
            }

            SessionManager::setFlash('success', 'Akses Admin Aktif', 'Selamat datang di Portal Administrator, ' . $admin->getNama() . '.');
            header('Location: ' . $admin->getRedirectPath());
            exit;
        } catch (AutentikasiException | ValidasiInputException $e) {
            if ($isJson) {
                $this->jsonResponse(['ok' => false, 'exception' => 'AutentikasiException', 'message' => $e->getMessage()], 403);
                return;
            }
            SessionManager::setFlash('error', 'AutentikasiException', $e->getMessage());
            header('Location: /admin/login');
            exit;
        }
    }

    public function logout(): void
    {
        SessionManager::logout();
        SessionManager::setFlash('success', 'Keluar Berhasil', 'Sesi Anda telah diakhiri dengan aman.');

        if ($this->wantsJson()) {
            $this->jsonResponse(['ok' => true, 'redirect' => '/login']);
            return;
        }

        header('Location: /login');
        exit;
    }

    public function dbStatus(): void
    {
        $db = Database::getInstance();
        $isConnected = $db->isNeonConnected();

        if ($isConnected && $db->getConnection() !== null) {
            try {
                $db->getConnection()->query('SELECT 1');
            } catch (\Throwable) {
                $isConnected = false;
            }
        }

        $this->jsonResponse([
            'ok' => true,
            'connected' => $isConnected,
            'driver' => $db->getDriver(),
            'label' => $db->getConnectionStatusLabel(),
            'mode' => $isConnected ? 'neon_postgresql' : 'local_fallback',
        ]);
    }

    private function wantsJson(): bool
    {
        $accept = $_SERVER['HTTP_ACCEPT'] ?? '';
        $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
        return str_contains($accept, 'application/json') || str_contains($contentType, 'application/json');
    }

    /**
     * @return array<string, mixed>
     */
    private function readRequestPayload(): array
    {
        $raw = file_get_contents('php://input');
        if (is_string($raw) && $raw !== '' && str_contains($_SERVER['CONTENT_TYPE'] ?? '', 'application/json')) {
            $decoded = json_decode($raw, true);
            if (is_array($decoded)) {
                return $decoded;
            }
        }
        return $_POST;
    }

    /**
     * @param array<string, mixed> $payload
     */
    private function assertCsrf(array $payload): void
    {
        $token = (string) ($payload['csrf_token'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? ''));
        if (!SessionManager::verifyCsrfToken($token)) {
            throw new ValidasiInputException('Token keamanan sesi tidak valid atau kedaluwarsa. Muat ulang halaman lalu coba lagi.');
        }
    }

    /**
     * @param array<string, mixed> $data
     */
    private function jsonResponse(array $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
    }
}
