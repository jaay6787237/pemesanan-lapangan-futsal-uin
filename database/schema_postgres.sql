-- =====================================================================
-- FUTSAL UIN RADEN INTAN — POSTGRESQL SCHEMA & SEED DATA
-- Cocok untuk: Neon (neon.tech), Railway, Render, atau PostgreSQL Lokal
-- =====================================================================

-- 1. Tabel Akun (Admin & Penyewa)
CREATE TABLE IF NOT EXISTS akun (
    id_akun SERIAL PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL CHECK (role IN ('admin', 'penyewa')),
    hak_akses VARCHAR(50) NULL,
    no_hp VARCHAR(20) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Tabel Lapangan (Vinyl & Sintetis)
CREATE TABLE IF NOT EXISTS lapangan (
    id_lapangan SERIAL PRIMARY KEY,
    nama_lapangan VARCHAR(100) NOT NULL,
    lokasi VARCHAR(150) NOT NULL,
    jenis_lapangan VARCHAR(20) NOT NULL CHECK (jenis_lapangan IN ('vinyl', 'sintetis')),
    harga_per_jam NUMERIC(10, 2) NOT NULL CHECK (harga_per_jam >= 0),
    diskon NUMERIC(5, 2) NOT NULL DEFAULT 0,
    ketebalan_lantai FLOAT NULL,
    biaya_perawatan NUMERIC(10, 2) NOT NULL DEFAULT 0,
    jenis_rumput VARCHAR(50) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. Tabel Jadwal Slot Waktu
CREATE TABLE IF NOT EXISTS jadwal (
    id_jadwal SERIAL PRIMARY KEY,
    id_lapangan INT NOT NULL REFERENCES lapangan(id_lapangan) ON DELETE CASCADE,
    tanggal DATE NOT NULL,
    jam_mulai TIME NOT NULL,
    jam_selesai TIME NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'tersedia' CHECK (status IN ('tersedia', 'dipesan')),
    UNIQUE (id_lapangan, tanggal, jam_mulai)
);

-- 4. Tabel Reservasi
CREATE TABLE IF NOT EXISTS reservasi (
    id_reservasi SERIAL PRIMARY KEY,
    kode_booking VARCHAR(30) NOT NULL UNIQUE,
    id_penyewa INT NOT NULL REFERENCES akun(id_akun) ON DELETE RESTRICT,
    id_lapangan INT NOT NULL REFERENCES lapangan(id_lapangan) ON DELETE RESTRICT,
    tanggal_main DATE NOT NULL,
    slot_jam TEXT NOT NULL,
    durasi INT NOT NULL CHECK (durasi > 0),
    total_biaya NUMERIC(12, 2) NOT NULL CHECK (total_biaya >= 0),
    status_reservasi VARCHAR(20) NOT NULL DEFAULT 'aktif' CHECK (status_reservasi IN ('aktif', 'selesai', 'batal')),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 5. Tabel Perlengkapan
CREATE TABLE IF NOT EXISTS perlengkapan (
    id_perlengkapan SERIAL PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    satuan VARCHAR(30) NOT NULL,
    harga_sewa NUMERIC(10, 2) NOT NULL CHECK (harga_sewa >= 0),
    stok INT NOT NULL DEFAULT 0 CHECK (stok >= 0),
    deskripsi TEXT NOT NULL DEFAULT ''
);

-- 6. Tabel Detail Sewa Perlengkapan
CREATE TABLE IF NOT EXISTS detail_sewa (
    id_detail SERIAL PRIMARY KEY,
    id_reservasi INT NOT NULL REFERENCES reservasi(id_reservasi) ON DELETE CASCADE,
    id_perlengkapan INT NOT NULL REFERENCES perlengkapan(id_perlengkapan) ON DELETE RESTRICT,
    jumlah INT NOT NULL CHECK (jumlah > 0),
    subtotal NUMERIC(10, 2) NOT NULL CHECK (subtotal >= 0)
);

-- 7. Tabel Pembayaran
CREATE TABLE IF NOT EXISTS pembayaran (
    id_pembayaran SERIAL PRIMARY KEY,
    id_reservasi INT NOT NULL UNIQUE REFERENCES reservasi(id_reservasi) ON DELETE CASCADE,
    metode VARCHAR(30) NOT NULL,
    jumlah NUMERIC(12, 2) NOT NULL CHECK (jumlah >= 0),
    status VARCHAR(20) NOT NULL DEFAULT 'pending' CHECK (status IN ('pending', 'lunas', 'gagal')),
    tanggal_bayar TIMESTAMP NULL
);

CREATE INDEX IF NOT EXISTS idx_jadwal_lapangan_tanggal ON jadwal(id_lapangan, tanggal);
CREATE INDEX IF NOT EXISTS idx_reservasi_penyewa ON reservasi(id_penyewa);
CREATE INDEX IF NOT EXISTS idx_reservasi_tanggal ON reservasi(tanggal_main);

-- =====================================================================
-- SEED DATA AWAL
-- =====================================================================

INSERT INTO akun (id_akun, nama, email, password, role, hak_akses, no_hp) VALUES
    (1, 'Administrator Arena UIN', 'admin@radenintan.ac.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'super_admin', '0812-7200-1968'),
    (101, 'Sohib Maulana Jaya', 'sohib.maulana@radenintan.ac.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'penyewa', NULL, '0812-7890-4412')
ON CONFLICT (email) DO NOTHING;

SELECT setval('akun_id_akun_seq', GREATEST((SELECT MAX(id_akun) FROM akun), 101));

INSERT INTO lapangan (id_lapangan, nama_lapangan, lokasi, jenis_lapangan, harga_per_jam, diskon, ketebalan_lantai, biaya_perawatan, jenis_rumput) VALUES
    (1, 'Lapangan A - Vinyl Pro', 'Sport Center Indoor Timur', 'vinyl', 120000.00, 10.00, 8.0, 0.00, NULL),
    (2, 'Lapangan B - Sintetis Arena', 'Sport Center Indoor Barat', 'sintetis', 150000.00, 0.00, NULL, 15000.00, 'Sintetis Monofilament')
ON CONFLICT (id_lapangan) DO NOTHING;

SELECT setval('lapangan_id_lapangan_seq', GREATEST((SELECT MAX(id_lapangan) FROM lapangan), 2));

INSERT INTO perlengkapan (id_perlengkapan, nama, satuan, harga_sewa, stok, deskripsi) VALUES
    (1, 'Bola Futsal Pro FIFA Quality', 'sesi', 15000.00, 8, 'Bola futsal low-bounce standar pertandingan resmi dengan daya pantul stabil.'),
    (2, 'Rompi Tim (1 Set / 10 Pcs)', 'sesi', 20000.00, 5, 'Paket 10 rompi latihan ringan & bersih untuk membedakan dua tim saat tanding.'),
    (3, 'Sepatu Futsal Arena Grip', 'pasang', 25000.00, 12, 'Tersedia ukuran 39-44 dengan sol karet non-marking khusus lantai vinyl & sintetis.')
ON CONFLICT (id_perlengkapan) DO NOTHING;

SELECT setval('perlengkapan_id_perlengkapan_seq', GREATEST((SELECT MAX(id_perlengkapan) FROM perlengkapan), 3));

INSERT INTO jadwal (id_lapangan, tanggal, jam_mulai, jam_selesai, status) VALUES
    (1, '2026-11-27', '16:00:00', '17:00:00', 'dipesan'),
    (1, '2026-11-27', '17:00:00', '18:00:00', 'dipesan'),
    (2, '2026-11-27', '19:00:00', '20:00:00', 'dipesan'),
    (2, '2026-11-27', '20:00:00', '21:00:00', 'dipesan'),
    (1, '2026-11-28', '09:00:00', '10:00:00', 'dipesan'),
    (1, '2026-11-28', '19:00:00', '20:00:00', 'dipesan')
ON CONFLICT (id_lapangan, tanggal, jam_mulai) DO NOTHING;

INSERT INTO reservasi (id_reservasi, kode_booking, id_penyewa, id_lapangan, tanggal_main, slot_jam, durasi, total_biaya, status_reservasi) VALUES
    (1, 'RSV-2026-089', 101, 1, '2026-11-27', '16:00 - 17:00, 17:00 - 18:00', 2, 251000.00, 'aktif'),
    (2, 'RSV-2026-088', 101, 2, '2026-11-27', '19:00 - 20:00, 20:00 - 21:00', 2, 330000.00, 'aktif'),
    (3, 'RSV-2026-082', 101, 1, '2026-11-20', '20:00 - 21:00', 1, 108000.00, 'selesai')
ON CONFLICT (kode_booking) DO NOTHING;

SELECT setval('reservasi_id_reservasi_seq', GREATEST((SELECT MAX(id_reservasi) FROM reservasi), 3));

INSERT INTO detail_sewa (id_detail, id_reservasi, id_perlengkapan, jumlah, subtotal) VALUES
    (1, 1, 1, 1, 15000.00),
    (2, 1, 2, 1, 20000.00),
    (3, 2, 1, 1, 15000.00)
ON CONFLICT (id_detail) DO NOTHING;

SELECT setval('detail_sewa_id_detail_seq', GREATEST((SELECT MAX(id_detail) FROM detail_sewa), 3));

INSERT INTO pembayaran (id_pembayaran, id_reservasi, metode, jumlah, status, tanggal_bayar) VALUES
    (1, 1, 'QRIS Instan', 251000.00, 'lunas', '2026-11-26 10:15:00'),
    (2, 2, 'Transfer Bank', 330000.00, 'lunas', '2026-11-26 14:20:00'),
    (3, 3, 'QRIS Instan', 108000.00, 'lunas', '2026-11-19 18:00:00')
ON CONFLICT (id_reservasi) DO NOTHING;

SELECT setval('pembayaran_id_pembayaran_seq', GREATEST((SELECT MAX(id_pembayaran) FROM pembayaran), 3));
