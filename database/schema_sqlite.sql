-- =====================================================================
-- FUTSAL UIN RADEN INTAN — SQLITE 3 SCHEMA & SEED DATA
-- Catatan: Database.php otomatis membuat tabel & seed data ini secara
-- otomatis saat DB_CONNECTION=sqlite digunakan.
-- =====================================================================

PRAGMA foreign_keys = ON;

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
