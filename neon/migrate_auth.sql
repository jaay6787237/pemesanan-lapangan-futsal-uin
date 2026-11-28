-- =====================================================================
-- FUTSAL UIN RADEN INTAN — SAFE IDEMPOTENT NEON POSTGRESQL MIGRATION
-- Jalankan script ini pada Neon SQL Editor untuk menyiapkan tabel akun
-- beserta kolom username dan data akun demo Admin & Pelanggan.
-- =====================================================================

-- 1. Tabel Akun (Admin & Pelanggan)
CREATE TABLE IF NOT EXISTS akun (
    id_akun SERIAL PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    username VARCHAR(50) UNIQUE,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL CHECK (role IN ('admin', 'penyewa')),
    hak_akses VARCHAR(50) NULL,
    no_hp VARCHAR(20) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Migrasi aman apabila tabel 'akun' sudah ada sebelumnya tanpa kolom 'username'
ALTER TABLE akun ADD COLUMN IF NOT EXISTS username VARCHAR(50);

DO $$
BEGIN
    IF NOT EXISTS (
        SELECT 1 FROM pg_constraint WHERE conname = 'akun_username_key'
    ) THEN
        ALTER TABLE akun ADD CONSTRAINT akun_username_key UNIQUE (username);
    END IF;
END $$;

-- 2. Pastikan tabel operasional arena tersedia (idempoten)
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

CREATE TABLE IF NOT EXISTS jadwal (
    id_jadwal SERIAL PRIMARY KEY,
    id_lapangan INT NOT NULL REFERENCES lapangan(id_lapangan) ON DELETE CASCADE,
    tanggal DATE NOT NULL,
    jam_mulai TIME NOT NULL,
    jam_selesai TIME NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'tersedia' CHECK (status IN ('tersedia', 'dipesan')),
    UNIQUE (id_lapangan, tanggal, jam_mulai)
);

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

CREATE TABLE IF NOT EXISTS perlengkapan (
    id_perlengkapan SERIAL PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    satuan VARCHAR(30) NOT NULL,
    harga_sewa NUMERIC(10, 2) NOT NULL CHECK (harga_sewa >= 0),
    stok INT NOT NULL DEFAULT 0 CHECK (stok >= 0),
    deskripsi TEXT NOT NULL DEFAULT ''
);

CREATE TABLE IF NOT EXISTS detail_sewa (
    id_detail SERIAL PRIMARY KEY,
    id_reservasi INT NOT NULL REFERENCES reservasi(id_reservasi) ON DELETE CASCADE,
    id_perlengkapan INT NOT NULL REFERENCES perlengkapan(id_perlengkapan) ON DELETE RESTRICT,
    jumlah INT NOT NULL CHECK (jumlah > 0),
    subtotal NUMERIC(10, 2) NOT NULL CHECK (subtotal >= 0)
);

CREATE TABLE IF NOT EXISTS pembayaran (
    id_pembayaran SERIAL PRIMARY KEY,
    id_reservasi INT NOT NULL UNIQUE REFERENCES reservasi(id_reservasi) ON DELETE CASCADE,
    metode VARCHAR(30) NOT NULL,
    jumlah NUMERIC(12, 2) NOT NULL CHECK (jumlah >= 0),
    status VARCHAR(20) NOT NULL DEFAULT 'pending' CHECK (status IN ('pending', 'lunas', 'gagal')),
    tanggal_bayar TIMESTAMP NULL
);

CREATE INDEX IF NOT EXISTS idx_akun_username ON akun(username);
CREATE INDEX IF NOT EXISTS idx_jadwal_lapangan_tanggal ON jadwal(id_lapangan, tanggal);
CREATE INDEX IF NOT EXISTS idx_reservasi_penyewa ON reservasi(id_penyewa);

-- 3. Seed Akun Demo Admin & Pelanggan secara aman
-- Admin Demo     -> username: admin_uin     | password: AdminUIN2026!
-- Pelanggan Demo -> username: sohib_futsal  | password: Pelanggan2026!
INSERT INTO akun (nama, username, email, password, role, hak_akses, no_hp)
VALUES
  ('Admin Arena UIN', 'admin_uin', 'admin@futsal-uin.ac.id', '$2y$10$OpPRn4IaotApXZnd4BKAWuzK6D77a7WukgZLoR6aU6sUjq.5Qm/d6', 'admin', 'Super Admin Arena', '0812-7200-1968'),
  ('Sohib Maulana Jaya', 'sohib_futsal', 'sohib.maulana@radenintan.ac.id', '$2y$10$d9dbeeql06deT2q0.ZtCt.yTmT/IR.HrWheK86384fUgwc9n26UF2', 'penyewa', NULL, '0812-7890-4412')
ON CONFLICT (email) DO UPDATE
SET username = EXCLUDED.username,
    password = EXCLUDED.password,
    role = EXCLUDED.role,
    hak_akses = EXCLUDED.hak_akses,
    no_hp = EXCLUDED.no_hp;

-- Sinkronisasi nama & username pada akun lama bila memakai email admin@radenintan.ac.id
UPDATE akun
SET username = COALESCE(username, 'admin_legacy')
WHERE email = 'admin@radenintan.ac.id' AND username IS NULL;

-- 4. Seed Data Arena Lapangan, Perlengkapan & Jadwal Contoh
INSERT INTO lapangan (id_lapangan, nama_lapangan, lokasi, jenis_lapangan, harga_per_jam, diskon, ketebalan_lantai, biaya_perawatan, jenis_rumput) VALUES
    (1, 'Lapangan A - Vinyl Pro', 'Sport Center Indoor Timur', 'vinyl', 120000.00, 10.00, 8.0, 0.00, NULL),
    (2, 'Lapangan B - Sintetis Arena', 'Sport Center Indoor Barat', 'sintetis', 150000.00, 0.00, NULL, 15000.00, 'Sintetis Monofilament')
ON CONFLICT (id_lapangan) DO NOTHING;

SELECT setval('lapangan_id_lapangan_seq', GREATEST((SELECT COALESCE(MAX(id_lapangan), 1) FROM lapangan), 2));

INSERT INTO perlengkapan (id_perlengkapan, nama, satuan, harga_sewa, stok, deskripsi) VALUES
    (1, 'Bola Futsal Pro FIFA Quality', 'sesi', 15000.00, 8, 'Bola futsal low-bounce standar pertandingan resmi dengan daya pantul stabil.'),
    (2, 'Rompi Tim (1 Set / 10 Pcs)', 'sesi', 20000.00, 5, 'Paket 10 rompi latihan ringan & bersih untuk membedakan dua tim saat tanding.'),
    (3, 'Sepatu Futsal Arena Grip', 'pasang', 25000.00, 12, 'Tersedia ukuran 39-44 dengan sol karet non-marking khusus lantai vinyl & sintetis.')
ON CONFLICT (id_perlengkapan) DO NOTHING;

SELECT setval('perlengkapan_id_perlengkapan_seq', GREATEST((SELECT COALESCE(MAX(id_perlengkapan), 1) FROM perlengkapan), 3));

-- 5. Seed Jadwal, Reservasi & Pembayaran Contoh (idempoten, aman untuk DB baru maupun lama)
INSERT INTO jadwal (id_lapangan, tanggal, jam_mulai, jam_selesai, status) VALUES
    (1, '2026-11-27', '16:00:00', '17:00:00', 'dipesan'),
    (1, '2026-11-27', '17:00:00', '18:00:00', 'dipesan'),
    (2, '2026-11-27', '19:00:00', '20:00:00', 'dipesan'),
    (2, '2026-11-27', '20:00:00', '21:00:00', 'dipesan'),
    (1, '2026-11-28', '09:00:00', '10:00:00', 'dipesan'),
    (1, '2026-11-28', '19:00:00', '20:00:00', 'dipesan')
ON CONFLICT (id_lapangan, tanggal, jam_mulai) DO NOTHING;

INSERT INTO reservasi (kode_booking, id_penyewa, id_lapangan, tanggal_main, slot_jam, durasi, total_biaya, status_reservasi)
SELECT v.kode_booking, a.id_akun, v.id_lapangan, v.tanggal_main::DATE, v.slot_jam, v.durasi, v.total_biaya, v.status_reservasi
FROM (
    VALUES
        ('RSV-2026-089', 1, '2026-11-27', '16:00 - 17:00, 17:00 - 18:00', 2, 251000.00, 'aktif'),
        ('RSV-2026-088', 2, '2026-11-27', '19:00 - 20:00, 20:00 - 21:00', 2, 330000.00, 'aktif'),
        ('RSV-2026-082', 1, '2026-11-20', '20:00 - 21:00', 1, 108000.00, 'selesai')
) AS v(kode_booking, id_lapangan, tanggal_main, slot_jam, durasi, total_biaya, status_reservasi)
JOIN akun a ON a.username = 'sohib_futsal'
ON CONFLICT (kode_booking) DO NOTHING;

INSERT INTO detail_sewa (id_reservasi, id_perlengkapan, jumlah, subtotal)
SELECT r.id_reservasi, v.id_perlengkapan, v.jumlah, v.subtotal
FROM (
    VALUES
        ('RSV-2026-089', 1, 1, 15000.00),
        ('RSV-2026-089', 2, 1, 20000.00),
        ('RSV-2026-088', 1, 1, 15000.00)
) AS v(kode_booking, id_perlengkapan, jumlah, subtotal)
JOIN reservasi r ON r.kode_booking = v.kode_booking
WHERE NOT EXISTS (
    SELECT 1 FROM detail_sewa ds
    WHERE ds.id_reservasi = r.id_reservasi AND ds.id_perlengkapan = v.id_perlengkapan
);

INSERT INTO pembayaran (id_reservasi, metode, jumlah, status, tanggal_bayar)
SELECT r.id_reservasi, v.metode, v.jumlah, v.status, v.tanggal_bayar::TIMESTAMP
FROM (
    VALUES
        ('RSV-2026-089', 'QRIS Instan', 251000.00, 'lunas', '2026-11-26 10:15:00'),
        ('RSV-2026-088', 'Transfer Bank', 330000.00, 'lunas', '2026-11-26 14:20:00'),
        ('RSV-2026-082', 'QRIS Instan', 108000.00, 'lunas', '2026-11-19 18:00:00')
) AS v(kode_booking, metode, jumlah, status, tanggal_bayar)
JOIN reservasi r ON r.kode_booking = v.kode_booking
ON CONFLICT (id_reservasi) DO NOTHING;

