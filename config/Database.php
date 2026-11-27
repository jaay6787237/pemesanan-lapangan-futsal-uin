<?php

declare(strict_types=1);

namespace App\Config;

use PDO;
use PDOException;

/**
 * Multi-Driver Singleton Database Connection Manager (PDO).
 * Mendukung SQLite (lokal zero-config), MySQL/MariaDB (XAMPP, Laragon, Aiven, TiDB),
 * PostgreSQL (Neon, Railway, Render, lokal), dan JSON File Storage fallback.
 */
final class Database
{
    private static ?self $instance = null;
    private ?PDO $connection = null;
    private string $driver = 'json';
    private bool $fallbackMode = false;
    private string $sessionKey = 'futsal_uin_fallback_store';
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
            if ($name !== '' && getenv($name) === false) {
                putenv("{$name}={$value}");
                $_ENV[$name] = $value;
            }
        }
    }

    private function initializeConnection(): void
    {
        $databaseUrl = trim((string) (getenv('DATABASE_URL') ?: ''), " \t\n\r\0\x0B\"'");
        $requestedDriver = strtolower(trim((string) (getenv('DB_CONNECTION') ?: '')));

        if ($databaseUrl !== '') {
            if ($this->connectFromUrl($databaseUrl)) {
                return;
            }
        }

        if ($requestedDriver === 'json') {
            $this->activateFallbackMode();
            return;
        }

        $host = trim((string) (getenv('DB_HOST') ?: getenv('SUPABASE_DB_HOST') ?: ''));
        $port = trim((string) (getenv('DB_PORT') ?: getenv('SUPABASE_DB_PORT') ?: ''));
        $dbname = trim((string) (getenv('DB_DATABASE') ?: getenv('SUPABASE_DB_NAME') ?: ''));
        $user = trim((string) (getenv('DB_USERNAME') ?: getenv('SUPABASE_DB_USER') ?: ''));
        $password = (string) (getenv('DB_PASSWORD') ?: getenv('SUPABASE_DB_PASSWORD') ?: '');
        $sslmode = trim((string) (getenv('DB_SSLMODE') ?: getenv('SUPABASE_DB_SSLMODE') ?: 'prefer'));

        if ($requestedDriver === '') {
            if ($host !== '' && $user !== '') {
                $requestedDriver = ($port === '3306') ? 'mysql' : 'pgsql';
            } elseif (extension_loaded('pdo_sqlite')) {
                $requestedDriver = 'sqlite';
            } else {
                $requestedDriver = 'json';
            }
        }

        if ($requestedDriver === 'mysql') {
            if ($this->connectMysql($host, $port !== '' ? $port : '3306', $dbname !== '' ? $dbname : 'futsal_uin', $user, $password)) {
                return;
            }
        } elseif ($requestedDriver === 'pgsql') {
            if ($this->connectPgsql($host, $port !== '' ? $port : '5432', $dbname !== '' ? $dbname : 'postgres', $user, $password, $sslmode)) {
                return;
            }
        } elseif ($requestedDriver === 'sqlite') {
            if ($this->connectSqlite($dbname)) {
                return;
            }
        }

        $this->activateFallbackMode();
    }

    private function connectFromUrl(string $url): bool
    {
        $parts = parse_url($url);
        if (!is_array($parts) || !isset($parts['scheme'])) {
            return false;
        }

        $scheme = strtolower((string) $parts['scheme']);
        $host = (string) ($parts['host'] ?? '');
        $user = isset($parts['user']) ? urldecode((string) $parts['user']) : '';
        $password = isset($parts['pass']) ? urldecode((string) $parts['pass']) : '';
        $dbname = ltrim((string) ($parts['path'] ?? ''), '/');

        parse_str((string) ($parts['query'] ?? ''), $query);

        if (in_array($scheme, ['postgres', 'postgresql', 'pgsql'], true)) {
            $port = (string) ($parts['port'] ?? '5432');
            $sslmode = (string) ($query['sslmode'] ?? 'require');
            return $this->connectPgsql($host, $port, $dbname !== '' ? $dbname : 'neondb', $user, $password, $sslmode);
        }

        if (in_array($scheme, ['mysql', 'mariadb'], true)) {
            $port = (string) ($parts['port'] ?? '3306');
            return $this->connectMysql($host, $port, $dbname !== '' ? $dbname : 'futsal_uin', $user, $password);
        }

        if ($scheme === 'sqlite') {
            $path = (string) ($parts['path'] ?? '');
            return $this->connectSqlite($path);
        }

        return false;
    }

    private function connectMysql(string $host, string $port, string $dbname, string $user, string $password): bool
    {
        if ($host === '' || $user === '' || !extension_loaded('pdo_mysql')) {
            return false;
        }

        try {
            $dsn = sprintf(
                'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
                $host,
                $port,
                $dbname
            );
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];

            $sslCa = trim((string) (getenv('DB_SSL_CA') ?: ''));
            if ($sslCa !== '' && is_file($sslCa) && defined('PDO::MYSQL_ATTR_SSL_CA')) {
                $options[PDO::MYSQL_ATTR_SSL_CA] = $sslCa;
            }

            $this->connection = new PDO($dsn, $user, $password, $options);
            $this->driver = 'mysql';
            $this->fallbackMode = false;
            return true;
        } catch (PDOException $e) {
            error_log('MySQL PDO connection failed: ' . $e->getMessage());
            $this->connection = null;
            return false;
        }
    }

    private function connectPgsql(
        string $host,
        string $port,
        string $dbname,
        string $user,
        string $password,
        string $sslmode
    ): bool {
        if ($host === '' || $user === '' || $password === '' || !extension_loaded('pdo_pgsql')) {
            return false;
        }

        try {
            $dsn = sprintf(
                'pgsql:host=%s;port=%s;dbname=%s;sslmode=%s',
                $host,
                $port,
                $dbname,
                $sslmode !== '' ? $sslmode : 'prefer'
            );

            $this->connection = new PDO($dsn, $user, $password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
            $this->driver = 'pgsql';
            $this->fallbackMode = false;
            return true;
        } catch (PDOException $e) {
            error_log('PostgreSQL PDO connection failed: ' . $e->getMessage());
            $this->connection = null;
            return false;
        }
    }

    private function connectSqlite(string $configuredPath): bool
    {
        if (!extension_loaded('pdo_sqlite')) {
            return false;
        }

        $rootDir = dirname(__DIR__);
        $targetPath = $configuredPath !== ''
            ? $configuredPath
            : $rootDir . DIRECTORY_SEPARATOR . 'database' . DIRECTORY_SEPARATOR . 'futsal_uin.sqlite';

        if (!str_starts_with($targetPath, DIRECTORY_SEPARATOR) && !preg_match('/^[A-Za-z]:[\\\\\\/]/', $targetPath)) {
            $targetPath = $rootDir . DIRECTORY_SEPARATOR . ltrim($targetPath, '/\\');
        }

        $dir = dirname($targetPath);
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }

        if (!is_dir($dir) || !is_writable($dir)) {
            $targetPath = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'futsal_uin.sqlite';
        }

        try {
            $this->connection = new PDO('sqlite:' . $targetPath, null, null, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
            $this->connection->exec('PRAGMA foreign_keys = ON;');
            $this->bootstrapSqliteIfNeeded($this->connection);
            $this->driver = 'sqlite';
            $this->fallbackMode = false;
            return true;
        } catch (PDOException $e) {
            error_log('SQLite PDO connection failed: ' . $e->getMessage());
            $this->connection = null;
            return false;
        }
    }

    private function bootstrapSqliteIfNeeded(PDO $pdo): void
    {
        $check = $pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name='akun'");
        if ($check !== false && $check->fetchColumn() !== false) {
            return;
        }

        $pdo->beginTransaction();
        try {
            $pdo->exec("
                CREATE TABLE IF NOT EXISTS akun (
                    id_akun INTEGER PRIMARY KEY AUTOINCREMENT,
                    nama TEXT NOT NULL,
                    email TEXT NOT NULL UNIQUE,
                    password TEXT NOT NULL,
                    role TEXT NOT NULL CHECK (role IN ('admin', 'penyewa')),
                    hak_akses TEXT NULL,
                    no_hp TEXT NULL,
                    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
                );
                CREATE TABLE IF NOT EXISTS lapangan (
                    id_lapangan INTEGER PRIMARY KEY AUTOINCREMENT,
                    nama_lapangan TEXT NOT NULL,
                    lokasi TEXT NOT NULL,
                    jenis_lapangan TEXT NOT NULL CHECK (jenis_lapangan IN ('vinyl', 'sintetis')),
                    harga_per_jam REAL NOT NULL CHECK (harga_per_jam >= 0),
                    diskon REAL NOT NULL DEFAULT 0,
                    ketebalan_lantai REAL NULL,
                    biaya_perawatan REAL NOT NULL DEFAULT 0,
                    jenis_rumput TEXT NULL,
                    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
                );
                CREATE TABLE IF NOT EXISTS jadwal (
                    id_jadwal INTEGER PRIMARY KEY AUTOINCREMENT,
                    id_lapangan INTEGER NOT NULL REFERENCES lapangan(id_lapangan) ON DELETE CASCADE,
                    tanggal TEXT NOT NULL,
                    jam_mulai TEXT NOT NULL,
                    jam_selesai TEXT NOT NULL,
                    status TEXT NOT NULL DEFAULT 'tersedia' CHECK (status IN ('tersedia', 'dipesan')),
                    UNIQUE (id_lapangan, tanggal, jam_mulai)
                );
                CREATE TABLE IF NOT EXISTS reservasi (
                    id_reservasi INTEGER PRIMARY KEY AUTOINCREMENT,
                    kode_booking TEXT NOT NULL UNIQUE,
                    id_penyewa INTEGER NOT NULL REFERENCES akun(id_akun) ON DELETE RESTRICT,
                    id_lapangan INTEGER NOT NULL REFERENCES lapangan(id_lapangan) ON DELETE RESTRICT,
                    tanggal_main TEXT NOT NULL,
                    slot_jam TEXT NOT NULL,
                    durasi INTEGER NOT NULL CHECK (durasi > 0),
                    total_biaya REAL NOT NULL CHECK (total_biaya >= 0),
                    status_reservasi TEXT NOT NULL DEFAULT 'aktif' CHECK (status_reservasi IN ('aktif', 'selesai', 'batal')),
                    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
                );
                CREATE TABLE IF NOT EXISTS perlengkapan (
                    id_perlengkapan INTEGER PRIMARY KEY AUTOINCREMENT,
                    nama TEXT NOT NULL,
                    satuan TEXT NOT NULL,
                    harga_sewa REAL NOT NULL CHECK (harga_sewa >= 0),
                    stok INTEGER NOT NULL DEFAULT 0 CHECK (stok >= 0),
                    deskripsi TEXT NOT NULL DEFAULT ''
                );
                CREATE TABLE IF NOT EXISTS detail_sewa (
                    id_detail INTEGER PRIMARY KEY AUTOINCREMENT,
                    id_reservasi INTEGER NOT NULL REFERENCES reservasi(id_reservasi) ON DELETE CASCADE,
                    id_perlengkapan INTEGER NOT NULL REFERENCES perlengkapan(id_perlengkapan) ON DELETE RESTRICT,
                    jumlah INTEGER NOT NULL CHECK (jumlah > 0),
                    subtotal REAL NOT NULL CHECK (subtotal >= 0)
                );
                CREATE TABLE IF NOT EXISTS pembayaran (
                    id_pembayaran INTEGER PRIMARY KEY AUTOINCREMENT,
                    id_reservasi INTEGER NOT NULL UNIQUE REFERENCES reservasi(id_reservasi) ON DELETE CASCADE,
                    metode TEXT NOT NULL,
                    jumlah REAL NOT NULL CHECK (jumlah >= 0),
                    status TEXT NOT NULL DEFAULT 'pending' CHECK (status IN ('pending', 'lunas', 'gagal')),
                    tanggal_bayar DATETIME NULL
                );
                CREATE INDEX IF NOT EXISTS idx_jadwal_lapangan_tanggal ON jadwal(id_lapangan, tanggal);
                CREATE INDEX IF NOT EXISTS idx_reservasi_penyewa ON reservasi(id_penyewa);
                CREATE INDEX IF NOT EXISTS idx_reservasi_tanggal ON reservasi(tanggal_main);
            ");

            $adminHash = password_hash('admin123', PASSWORD_BCRYPT);
            $userHash = password_hash('penyewa123', PASSWORD_BCRYPT);
            $stmtAkun = $pdo->prepare('INSERT OR IGNORE INTO akun (id_akun, nama, email, password, role, hak_akses, no_hp) VALUES (?, ?, ?, ?, ?, ?, ?)');
            $stmtAkun->execute([1, 'Administrator Arena UIN', 'admin@radenintan.ac.id', $adminHash, 'admin', 'super_admin', '0812-7200-1968']);
            $stmtAkun->execute([101, 'Sohib Maulana Jaya', 'sohib.maulana@radenintan.ac.id', $userHash, 'penyewa', null, '0812-7890-4412']);

            $stmtLap = $pdo->prepare('INSERT OR IGNORE INTO lapangan (id_lapangan, nama_lapangan, lokasi, jenis_lapangan, harga_per_jam, diskon, ketebalan_lantai, biaya_perawatan, jenis_rumput) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
            $stmtLap->execute([1, 'Lapangan A - Vinyl Pro', 'Sport Center Indoor Timur', 'vinyl', 120000.00, 10.00, 8.0, 0.00, null]);
            $stmtLap->execute([2, 'Lapangan B - Sintetis Arena', 'Sport Center Indoor Barat', 'sintetis', 150000.00, 0.00, null, 15000.00, 'Sintetis Monofilament']);

            $stmtEq = $pdo->prepare('INSERT OR IGNORE INTO perlengkapan (id_perlengkapan, nama, satuan, harga_sewa, stok, deskripsi) VALUES (?, ?, ?, ?, ?, ?)');
            $stmtEq->execute([1, 'Bola Futsal Pro FIFA Quality', 'sesi', 15000.00, 8, 'Bola futsal low-bounce standar pertandingan resmi dengan daya pantul stabil.']);
            $stmtEq->execute([2, 'Rompi Tim (1 Set / 10 Pcs)', 'sesi', 20000.00, 5, 'Paket 10 rompi latihan ringan & bersih untuk membedakan dua tim saat tanding.']);
            $stmtEq->execute([3, 'Sepatu Futsal Arena Grip', 'pasang', 25000.00, 12, 'Tersedia ukuran 39-44 dengan sol karet non-marking khusus lantai vinyl & sintetis.']);

            $stmtJadwal = $pdo->prepare('INSERT OR IGNORE INTO jadwal (id_lapangan, tanggal, jam_mulai, jam_selesai, status) VALUES (?, ?, ?, ?, ?)');
            foreach ([
                [1, '2026-11-27', '16:00:00', '17:00:00', 'dipesan'],
                [1, '2026-11-27', '17:00:00', '18:00:00', 'dipesan'],
                [2, '2026-11-27', '19:00:00', '20:00:00', 'dipesan'],
                [2, '2026-11-27', '20:00:00', '21:00:00', 'dipesan'],
                [1, '2026-11-28', '09:00:00', '10:00:00', 'dipesan'],
                [1, '2026-11-28', '19:00:00', '20:00:00', 'dipesan'],
            ] as $slot) {
                $stmtJadwal->execute($slot);
            }

            $stmtRes = $pdo->prepare('INSERT OR IGNORE INTO reservasi (id_reservasi, kode_booking, id_penyewa, id_lapangan, tanggal_main, slot_jam, durasi, total_biaya, status_reservasi) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
            $stmtRes->execute([1, 'RSV-2026-089', 101, 1, '2026-11-27', '16:00 - 17:00, 17:00 - 18:00', 2, 251000.00, 'aktif']);
            $stmtRes->execute([2, 'RSV-2026-088', 101, 2, '2026-11-27', '19:00 - 20:00, 20:00 - 21:00', 2, 330000.00, 'aktif']);
            $stmtRes->execute([3, 'RSV-2026-082', 101, 1, '2026-11-20', '20:00 - 21:00', 1, 108000.00, 'selesai']);

            $stmtDet = $pdo->prepare('INSERT OR IGNORE INTO detail_sewa (id_detail, id_reservasi, id_perlengkapan, jumlah, subtotal) VALUES (?, ?, ?, ?, ?)');
            $stmtDet->execute([1, 1, 1, 1, 15000.00]);
            $stmtDet->execute([2, 1, 2, 1, 20000.00]);
            $stmtDet->execute([3, 2, 1, 1, 15000.00]);

            $stmtPay = $pdo->prepare('INSERT OR IGNORE INTO pembayaran (id_pembayaran, id_reservasi, metode, jumlah, status, tanggal_bayar) VALUES (?, ?, ?, ?, ?, ?)');
            $stmtPay->execute([1, 1, 'QRIS Instan', 251000.00, 'lunas', '2026-11-26 10:15:00']);
            $stmtPay->execute([2, 2, 'Transfer Bank', 330000.00, 'lunas', '2026-11-26 14:20:00']);
            $stmtPay->execute([3, 3, 'QRIS Instan', 108000.00, 'lunas', '2026-11-19 18:00:00']);

            $pdo->commit();
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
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
            $this->jsonFilePath = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'futsal_uin_data.json';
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
                if (is_array($decoded) && isset($decoded['lapangan'], $decoded['reservasi'])) {
                    $_SESSION[$this->sessionKey] = $decoded;
                    return;
                }
            }
        }

        $_SESSION[$this->sessionKey] = [
            'akun' => [
                [
                    'id_akun' => 1,
                    'nama' => 'Administrator Arena UIN',
                    'email' => 'admin@radenintan.ac.id',
                    'password' => password_hash('admin123', PASSWORD_BCRYPT),
                    'role' => 'admin',
                    'hak_akses' => 'super_admin',
                    'no_hp' => '0812-7200-1968',
                ],
                [
                    'id_akun' => 101,
                    'nama' => 'Sohib Maulana Jaya',
                    'email' => 'sohib.maulana@radenintan.ac.id',
                    'password' => password_hash('penyewa123', PASSWORD_BCRYPT),
                    'role' => 'penyewa',
                    'hak_akses' => null,
                    'no_hp' => '0812-7890-4412',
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
