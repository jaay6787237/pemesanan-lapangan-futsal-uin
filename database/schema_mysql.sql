-- =====================================================================
-- FUTSAL UIN RADEN INTAN — MYSQL / MARIADB SCHEMA & SEED DATA
-- Cocok untuk: XAMPP, Laragon, cPanel, TiDB Cloud, Aiven, Railway MySQL
-- =====================================================================

CREATE DATABASE IF NOT EXISTS futsal_uin
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE futsal_uin;

-- 1. Tabel Akun (Admin & Penyewa)
CREATE TABLE IF NOT EXISTS akun (
    id_akun INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'penyewa') NOT NULL,
    hak_akses VARCHAR(50) NULL,
    no_hp VARCHAR(20) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Tabel Lapangan (Vinyl & Sintetis)
CREATE TABLE IF NOT EXISTS lapangan (
    id_lapangan INT AUTO_INCREMENT PRIMARY KEY,
    nama_lapangan VARCHAR(100) NOT NULL,
    lokasi VARCHAR(150) NOT NULL,
    jenis_lapangan ENUM('vinyl', 'sintetis') NOT NULL,
    harga_per_jam DECIMAL(10, 2) NOT NULL,
    diskon DECIMAL(5, 2) NOT NULL DEFAULT 0.00,
    ketebalan_lantai DECIMAL(5, 2) NULL,
    biaya_perawatan DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    jenis_rumput VARCHAR(50) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Tabel Jadwal Slot Waktu
CREATE TABLE IF NOT EXISTS jadwal (
    id_jadwal INT AUTO_INCREMENT PRIMARY KEY,
    id_lapangan INT NOT NULL,
    tanggal DATE NOT NULL,
    jam_mulai TIME NOT NULL,
    jam_selesai TIME NOT NULL,
    status ENUM('tersedia', 'dipesan') NOT NULL DEFAULT 'tersedia',
    UNIQUE KEY uq_jadwal_slot (id_lapangan, tanggal, jam_mulai),
    INDEX idx_jadwal_lapangan_tanggal (id_lapangan, tanggal),
    CONSTRAINT fk_jadwal_lapangan FOREIGN KEY (id_lapangan)
        REFERENCES lapangan(id_lapangan) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Tabel Reservasi
CREATE TABLE IF NOT EXISTS reservasi (
    id_reservasi INT AUTO_INCREMENT PRIMARY KEY,
    kode_booking VARCHAR(30) NOT NULL UNIQUE,
    id_penyewa INT NOT NULL,
    id_lapangan INT NOT NULL,
    tanggal_main DATE NOT NULL,
    slot_jam TEXT NOT NULL,
    durasi INT NOT NULL,
    total_biaya DECIMAL(12, 2) NOT NULL,
    status_reservasi ENUM('aktif', 'selesai', 'batal') NOT NULL DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_reservasi_penyewa (id_penyewa),
    INDEX idx_reservasi_tanggal (tanggal_main),
    CONSTRAINT fk_reservasi_penyewa FOREIGN KEY (id_penyewa)
        REFERENCES akun(id_akun) ON DELETE RESTRICT,
    CONSTRAINT fk_reservasi_lapangan FOREIGN KEY (id_lapangan)
        REFERENCES lapangan(id_lapangan) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Tabel Perlengkapan
CREATE TABLE IF NOT EXISTS perlengkapan (
    id_perlengkapan INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    satuan VARCHAR(30) NOT NULL,
    harga_sewa DECIMAL(10, 2) NOT NULL,
    stok INT NOT NULL DEFAULT 0,
    deskripsi TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Tabel Detail Sewa Perlengkapan
CREATE TABLE IF NOT EXISTS detail_sewa (
    id_detail INT AUTO_INCREMENT PRIMARY KEY,
    id_reservasi INT NOT NULL,
    id_perlengkapan INT NOT NULL,
    jumlah INT NOT NULL,
    subtotal DECIMAL(10, 2) NOT NULL,
    CONSTRAINT fk_detail_reservasi FOREIGN KEY (id_reservasi)
        REFERENCES reservasi(id_reservasi) ON DELETE CASCADE,
    CONSTRAINT fk_detail_perlengkapan FOREIGN KEY (id_perlengkapan)
        REFERENCES perlengkapan(id_perlengkapan) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. Tabel Pembayaran
CREATE TABLE IF NOT EXISTS pembayaran (
    id_pembayaran INT AUTO_INCREMENT PRIMARY KEY,
    id_reservasi INT NOT NULL UNIQUE,
    metode VARCHAR(30) NOT NULL,
    jumlah DECIMAL(12, 2) NOT NULL,
    status ENUM('pending', 'lunas', 'gagal') NOT NULL DEFAULT 'pending',
    tanggal_bayar DATETIME NULL,
    CONSTRAINT fk_pembayaran_reservasi FOREIGN KEY (id_reservasi)
        REFERENCES reservasi(id_reservasi) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================================
-- SEED DATA AWAL
-- =====================================================================

INSERT IGNORE INTO akun (id_akun, nama, email, password, role, hak_akses, no_hp) VALUES
    (1, 'Administrator Arena UIN', 'admin@radenintan.ac.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'super_admin', '0812-7200-1968'),
    (101, 'Sohib Maulana Jaya', 'sohib.maulana@radenintan.ac.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'penyewa', NULL, '0812-7890-4412');

INSERT IGNORE INTO lapangan (id_lapangan, nama_lapangan, lokasi, jenis_lapangan, harga_per_jam, diskon, ketebalan_lantai, biaya_perawatan, jenis_rumput) VALUES
    (1, 'Lapangan A - Vinyl Pro', 'Sport Center Indoor Timur', 'vinyl', 120000.00, 10.00, 8.0, 0.00, NULL),
    (2, 'Lapangan B - Sintetis Arena', 'Sport Center Indoor Barat', 'sintetis', 150000.00, 0.00, NULL, 15000.00, 'Sintetis Monofilament');

INSERT IGNORE INTO perlengkapan (id_perlengkapan, nama, satuan, harga_sewa, stok, deskripsi) VALUES
    (1, 'Bola Futsal Pro FIFA Quality', 'sesi', 15000.00, 8, 'Bola futsal low-bounce standar pertandingan resmi dengan daya pantul stabil.'),
    (2, 'Rompi Tim (1 Set / 10 Pcs)', 'sesi', 20000.00, 5, 'Paket 10 rompi latihan ringan & bersih untuk membedakan dua tim saat tanding.'),
    (3, 'Sepatu Futsal Arena Grip', 'pasang', 25000.00, 12, 'Tersedia ukuran 39-44 dengan sol karet non-marking khusus lantai vinyl & sintetis.');

INSERT IGNORE INTO jadwal (id_lapangan, tanggal, jam_mulai, jam_selesai, status) VALUES
    (1, '2026-11-27', '16:00:00', '17:00:00', 'dipesan'),
    (1, '2026-11-27', '17:00:00', '18:00:00', 'dipesan'),
    (2, '2026-11-27', '19:00:00', '20:00:00', 'dipesan'),
    (2, '2026-11-27', '20:00:00', '21:00:00', 'dipesan'),
    (1, '2026-11-28', '09:00:00', '10:00:00', 'dipesan'),
    (1, '2026-11-28', '19:00:00', '20:00:00', 'dipesan');

INSERT IGNORE INTO reservasi (id_reservasi, kode_booking, id_penyewa, id_lapangan, tanggal_main, slot_jam, durasi, total_biaya, status_reservasi) VALUES
    (1, 'RSV-2026-089', 101, 1, '2026-11-27', '16:00 - 17:00, 17:00 - 18:00', 2, 251000.00, 'aktif'),
    (2, 'RSV-2026-088', 101, 2, '2026-11-27', '19:00 - 20:00, 20:00 - 21:00', 2, 330000.00, 'aktif'),
    (3, 'RSV-2026-082', 101, 1, '2026-11-20', '20:00 - 21:00', 1, 108000.00, 'selesai');

INSERT IGNORE INTO detail_sewa (id_detail, id_reservasi, id_perlengkapan, jumlah, subtotal) VALUES
    (1, 1, 1, 1, 15000.00),
    (2, 1, 2, 1, 20000.00),
    (3, 2, 1, 1, 15000.00);

INSERT IGNORE INTO pembayaran (id_pembayaran, id_reservasi, metode, jumlah, status, tanggal_bayar) VALUES
    (1, 1, 'QRIS Instan', 251000.00, 'lunas', '2026-11-26 10:15:00'),
    (2, 2, 'Transfer Bank', 330000.00, 'lunas', '2026-11-26 14:20:00'),
    (3, 3, 'QRIS Instan', 108000.00, 'lunas', '2026-11-19 18:00:00');
