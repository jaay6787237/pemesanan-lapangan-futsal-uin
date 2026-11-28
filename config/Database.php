<?php

declare(strict_types=1);

namespace App\Config;

use PDO;
use PDOException;

/**
 * Singleton Database Connection Manager untuk Neon Serverless PostgreSQL (PDO pgsql + SSL).
 * Mendukung DATABASE_URL dari environment Vercel / .env lokal, serta mode fallback aman jika
 * kredensial belum dikonfigurasi pada environment pengembangan lokal.
 */
final class Database
{
    private static ?self $instance = null;
    private ?PDO $connection = null;
    private string $driver = 'json';
    private bool $fallbackMode = false;
    private string $connectionError = '';
    private string $sessionKey = 'futsal_uin_fallback_store_v2';
    private string $jsonFilePath = '';

    private function __construct()
    {
        $this->loadDotEnv();
        $this->initializeConnection();
    }

    private function __clone()
    {
    }

    public function __wakeup(): void
    {
        throw new \RuntimeException('Cannot unserialize singleton Database.');
    }

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function loadDotEnv(): void
    {
        $envPath = dirname(__DIR__) . DIRECTORY_SEPARATOR . '.env';
        if (!is_file($envPath) || !is_readable($envPath)) {
            return;
        }

        $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if ($lines === false) {
            return;
        }

        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '' || str_starts_with($trimmed, '#') || !str_contains($trimmed, '=')) {
                continue;
            }
            [$name, $value] = explode('=', $trimmed, 2);
            $name = trim($name);
            $value = trim($value, " \t\n\r\0\x0B\"'");
            if ($name !== '' && getenv($name) === false && !isset($_ENV[$name])) {
                putenv("{$name}={$value}");
                $_ENV[$name] = $value;
            }
        }
    }

    private function readEnv(string $key): string
    {
        $val = getenv($key);
        if ($val !== false && $val !== '') {
            return trim((string) $val, " \t\n\r\0\x0B\"'");
        }
        if (isset($_ENV[$key]) && $_ENV[$key] !== '') {
            return trim((string) $_ENV[$key], " \t\n\r\0\x0B\"'");
        }
        if (isset($_SERVER[$key]) && $_SERVER[$key] !== '') {
            return trim((string) $_SERVER[$key], " \t\n\r\0\x0B\"'");
        }
        return '';
    }

    private function initializeConnection(): void
    {
        $databaseUrl = $this->readEnv('DATABASE_URL');

        if ($databaseUrl !== '') {
            if ($this->connectFromUrl($databaseUrl)) {
                return;
            }
        }

        $host = $this->readEnv('DB_HOST');
        $port = $this->readEnv('DB_PORT') ?: '5432';
        $dbname = $this->readEnv('DB_DATABASE') ?: 'neondb';
        $user = $this->readEnv('DB_USERNAME');
        $password = $this->readEnv('DB_PASSWORD');
        $sslmode = $this->readEnv('DB_SSLMODE') ?: 'require';

        if ($host !== '' && $user !== '' && $password !== '') {
            if ($this->connectPgsql($host, $port, $dbname, $user, $password, $sslmode)) {
                return;
            }
        }

        $this->activateFallbackMode();
    }

    private function connectFromUrl(string $url): bool
    {
        $parts = parse_url($url);
        if (!is_array($parts) || !isset($parts['scheme'])) {
            $this->connectionError = 'Format DATABASE_URL tidak valid.';
            return false;
        }

        $scheme = strtolower((string) $parts['scheme']);
        if (!in_array($scheme, ['postgres', 'postgresql', 'pgsql'], true)) {
            $this->connectionError = 'Skema DATABASE_URL harus PostgreSQL.';
            return false;
        }

        $host = (string) ($parts['host'] ?? '');
        $port = (string) ($parts['port'] ?? '5432');
        $user = isset($parts['user']) ? urldecode((string) $parts['user']) : '';
        $password = isset($parts['pass']) ? urldecode((string) $parts['pass']) : '';
        $dbname = ltrim((string) ($parts['path'] ?? ''), '/');

        parse_str((string) ($parts['query'] ?? ''), $query);
        $sslmode = (string) ($query['sslmode'] ?? 'require');
        if ($sslmode === '') {
            $sslmode = 'require';
        }

        return $this->connectPgsql(
            $host,
            $port,
            $dbname !== '' ? $dbname : 'neondb',
            $user,
            $password,
            $sslmode
        );
    }

    private function connectPgsql(
        string $host,
        string $port,
        string $dbname,
        string $user,
        string $password,
        string $sslmode = 'require'
    ): bool {
        if ($host === '' || $user === '' || $password === '' || !extension_loaded('pdo_pgsql')) {
            $this->connectionError = !extension_loaded('pdo_pgsql')
                ? 'Ekstensi PHP pdo_pgsql belum aktif.'
                : 'Variabel koneksi Neon PostgreSQL belum lengkap.';
            return false;
        }

        try {
            $dsn = sprintf(
                'pgsql:host=%s;port=%s;dbname=%s;sslmode=%s',
                $host,
                $port,
                $dbname,
                $sslmode !== '' ? $sslmode : 'require'
            );

            $this->connection = new PDO($dsn, $user, $password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::ATTR_TIMEOUT => 5,
            ]);
            $this->driver = 'pgsql';
            $this->fallbackMode = false;
            $this->connectionError = '';
            return true;
        } catch (PDOException $e) {
            error_log('Neon PostgreSQL PDO connection failed: ' . $e->getMessage());
            $this->connectionError = 'Gagal terhubung ke server Neon PostgreSQL.';
            $this->connection = null;
            return false;
        }
    }

    public function getConnection(): ?PDO
    {
        return $this->connection;
    }

    public function getDriver(): string
    {
        return $this->driver;
    }

    public function isFallbackMode(): bool
    {
        return $this->fallbackMode;
    }

    public function isNeonConnected(): bool
    {
        return !$this->fallbackMode && $this->connection !== null && $this->driver === 'pgsql';
    }

    public function getConnectionStatusLabel(): string
    {
        if ($this->isNeonConnected()) {
            return 'Database: Neon PostgreSQL Terhubung';
        }
        return 'Database: Mode Penyimpanan Lokal';
    }

    public function getConnectionError(): string
    {
        return $this->connectionError;
    }

    public function lastInsertId(string $table, string $primaryKey): int
    {
        if ($this->connection === null) {
            return 0;
        }
        if ($this->driver === 'pgsql') {
            return (int) $this->connection->lastInsertId("{$table}_{$primaryKey}_seq");
        }
        return (int) $this->connection->lastInsertId();
    }

    private function activateFallbackMode(): void
    {
        $this->driver = 'json';
        $this->fallbackMode = true;
        if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
            session_start();
        }

        $storageDir = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'storage';
        if (!is_dir($storageDir)) {
            @mkdir($storageDir, 0775, true);
        }
        if (is_dir($storageDir) && is_writable($storageDir)) {
            $this->jsonFilePath = $storageDir . DIRECTORY_SEPARATOR . 'futsal_data.json';
        } else {
            $this->jsonFilePath = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'futsal_uin_data_v2.json';
        }

        $this->seedFallbackStore();
        register_shutdown_function([$this, 'saveFallbackStore']);
    }

    public function &getFallbackStore(): array
    {
        if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
            session_start();
        }
        if (!isset($_SESSION[$this->sessionKey]) || !is_array($_SESSION[$this->sessionKey])) {
            $this->seedFallbackStore();
        }
        return $_SESSION[$this->sessionKey];
    }

    public function saveFallbackStore(): void
    {
        if (!$this->fallbackMode || $this->jsonFilePath === '') {
            return;
        }
        if (!isset($_SESSION[$this->sessionKey]) || !is_array($_SESSION[$this->sessionKey])) {
            return;
        }
        $encoded = json_encode($_SESSION[$this->sessionKey], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        if ($encoded !== false) {
            @file_put_contents($this->jsonFilePath, $encoded, LOCK_EX);
        }
    }

    private function seedFallbackStore(): void
    {
        if (isset($_SESSION[$this->sessionKey]) && is_array($_SESSION[$this->sessionKey])) {
            return;
        }

        if ($this->jsonFilePath !== '' && is_file($this->jsonFilePath) && is_readable($this->jsonFilePath)) {
            $raw = file_get_contents($this->jsonFilePath);
            if ($raw !== false) {
                $decoded = json_decode($raw, true);
                if (is_array($decoded) && isset($decoded['akun'], $decoded['lapangan'], $decoded['reservasi'])) {
                    $_SESSION[$this->sessionKey] = $decoded;
                    return;
                }
            }
        }

        $_SESSION[$this->sessionKey] = [
            'akun' => [
                [
                    'id_akun' => 1,
                    'nama' => 'Admin Arena UIN',
                    'username' => 'admin_uin',
                    'email' => 'admin@futsal-uin.ac.id',
                    'password' => '$2y$10$OpPRn4IaotApXZnd4BKAWuzK6D77a7WukgZLoR6aU6sUjq.5Qm/d6',
                    'role' => 'admin',
                    'hak_akses' => 'Super Admin Arena',
                    'no_hp' => '0812-7200-1968',
                    'created_at' => '2026-11-20 08:00:00',
                ],
                [
                    'id_akun' => 101,
                    'nama' => 'Sohib Maulana Jaya',
                    'username' => 'sohib_futsal',
                    'email' => 'sohib.maulana@radenintan.ac.id',
                    'password' => '$2y$10$d9dbeeql06deT2q0.ZtCt.yTmT/IR.HrWheK86384fUgwc9n26UF2',
                    'role' => 'penyewa',
                    'hak_akses' => null,
                    'no_hp' => '0812-7890-4412',
                    'created_at' => '2026-11-21 09:30:00',
                ],
            ],
            'lapangan' => [
                [
                    'id_lapangan' => 1,
                    'nama_lapangan' => 'Lapangan A - Vinyl Pro',
                    'lokasi' => 'Sport Center Indoor Timur',
                    'jenis_lapangan' => 'vinyl',
                    'harga_per_jam' => 120000.00,
                    'diskon' => 10.00,
                    'ketebalan_lantai' => 8.0,
                    'biaya_perawatan' => 0.00,
                    'jenis_rumput' => null,
                ],
                [
                    'id_lapangan' => 2,
                    'nama_lapangan' => 'Lapangan B - Sintetis Arena',
                    'lokasi' => 'Sport Center Indoor Barat',
                    'jenis_lapangan' => 'sintetis',
                    'harga_per_jam' => 150000.00,
                    'diskon' => 0.00,
                    'ketebalan_lantai' => null,
                    'biaya_perawatan' => 15000.00,
                    'jenis_rumput' => 'Sintetis Monofilament',
                ],
            ],
            'perlengkapan' => [
                [
                    'id_perlengkapan' => 1,
                    'nama' => 'Bola Futsal Pro FIFA Quality',
                    'satuan' => 'sesi',
                    'harga_sewa' => 15000.00,
                    'stok' => 8,
                    'deskripsi' => 'Bola futsal low-bounce standar pertandingan resmi dengan daya pantul stabil.',
                ],
                [
                    'id_perlengkapan' => 2,
                    'nama' => 'Rompi Tim (1 Set / 10 Pcs)',
                    'satuan' => 'sesi',
                    'harga_sewa' => 20000.00,
                    'stok' => 5,
                    'deskripsi' => 'Paket 10 rompi latihan ringan & bersih untuk membedakan dua tim saat tanding.',
                ],
                [
                    'id_perlengkapan' => 3,
                    'nama' => 'Sepatu Futsal Arena Grip',
                    'satuan' => 'pasang',
                    'harga_sewa' => 25000.00,
                    'stok' => 12,
                    'deskripsi' => 'Tersedia ukuran 39-44 dengan sol karet non-marking khusus lantai vinyl & sintetis.',
                ],
            ],
            'jadwal' => [
                ['id_jadwal' => 1, 'id_lapangan' => 1, 'tanggal' => '2026-11-27', 'jam_mulai' => '16:00:00', 'jam_selesai' => '17:00:00', 'status' => 'dipesan'],
                ['id_jadwal' => 2, 'id_lapangan' => 1, 'tanggal' => '2026-11-27', 'jam_mulai' => '17:00:00', 'jam_selesai' => '18:00:00', 'status' => 'dipesan'],
                ['id_jadwal' => 3, 'id_lapangan' => 2, 'tanggal' => '2026-11-27', 'jam_mulai' => '19:00:00', 'jam_selesai' => '20:00:00', 'status' => 'dipesan'],
                ['id_jadwal' => 4, 'id_lapangan' => 2, 'tanggal' => '2026-11-27', 'jam_mulai' => '20:00:00', 'jam_selesai' => '21:00:00', 'status' => 'dipesan'],
                ['id_jadwal' => 5, 'id_lapangan' => 1, 'tanggal' => '2026-11-28', 'jam_mulai' => '09:00:00', 'jam_selesai' => '10:00:00', 'status' => 'dipesan'],
                ['id_jadwal' => 6, 'id_lapangan' => 1, 'tanggal' => '2026-11-28', 'jam_mulai' => '19:00:00', 'jam_selesai' => '20:00:00', 'status' => 'dipesan'],
            ],
            'reservasi' => [
                [
                    'id_reservasi' => 1,
                    'kode_booking' => 'RSV-2026-089',
                    'id_penyewa' => 101,
                    'id_lapangan' => 1,
                    'tanggal_main' => '2026-11-27',
                    'slot_jam' => '16:00 - 17:00, 17:00 - 18:00',
                    'durasi' => 2,
                    'total_biaya' => 251000.00,
                    'status_reservasi' => 'aktif',
                ],
                [
                    'id_reservasi' => 2,
                    'kode_booking' => 'RSV-2026-088',
                    'id_penyewa' => 101,
                    'id_lapangan' => 2,
                    'tanggal_main' => '2026-11-27',
                    'slot_jam' => '19:00 - 20:00, 20:00 - 21:00',
                    'durasi' => 2,
                    'total_biaya' => 330000.00,
                    'status_reservasi' => 'aktif',
                ],
                [
                    'id_reservasi' => 3,
                    'kode_booking' => 'RSV-2026-082',
                    'id_penyewa' => 101,
                    'id_lapangan' => 1,
                    'tanggal_main' => '2026-11-20',
                    'slot_jam' => '20:00 - 21:00',
                    'durasi' => 1,
                    'total_biaya' => 108000.00,
                    'status_reservasi' => 'selesai',
                ],
            ],
            'detail_sewa' => [
                ['id_detail' => 1, 'id_reservasi' => 1, 'id_perlengkapan' => 1, 'jumlah' => 1, 'subtotal' => 15000.00],
                ['id_detail' => 2, 'id_reservasi' => 1, 'id_perlengkapan' => 2, 'jumlah' => 1, 'subtotal' => 20000.00],
                ['id_detail' => 3, 'id_reservasi' => 2, 'id_perlengkapan' => 1, 'jumlah' => 1, 'subtotal' => 15000.00],
            ],
            'pembayaran' => [
                ['id_pembayaran' => 1, 'id_reservasi' => 1, 'metode' => 'QRIS Instan', 'jumlah' => 251000.00, 'status' => 'lunas', 'tanggal_bayar' => '2026-11-26 10:15:00'],
                ['id_pembayaran' => 2, 'id_reservasi' => 2, 'metode' => 'Transfer Bank', 'jumlah' => 330000.00, 'status' => 'lunas', 'tanggal_bayar' => '2026-11-26 14:20:00'],
                ['id_pembayaran' => 3, 'id_reservasi' => 3, 'metode' => 'QRIS Instan', 'jumlah' => 108000.00, 'status' => 'lunas', 'tanggal_bayar' => '2026-11-19 18:00:00'],
            ],
            'current_user_id' => 101,
        ];

        $this->saveFallbackStore();
    }
}
