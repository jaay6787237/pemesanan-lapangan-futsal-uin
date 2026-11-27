# FUTSAL UIN RADEN INTAN — Sistem Penyewaan Lapangan Futsal & Manajemen Arena

Aplikasi web reservasi lapangan futsal resmi untuk **UIN Raden Intan Lampung** yang dibangun dengan **Native PHP 8.2+ Object-Oriented Programming (OOP)** dan **PDO Prepared Statements** dengan dukungan multi-database (**SQLite lokal**, **MySQL / MariaDB**, **Neon / Railway PostgreSQL**, atau **JSON File Storage**), serta siap dideploy ke **Vercel** melalui runtime `vercel-php`.

---

## Arsitektur PHP OOP & Struktur Direktori

```text
futsal-uin-raden-intan/
├── config/
│   └── Database.php                  # Singleton PDO Multi-Driver (SQLite, MySQL, PostgreSQL, JSON)
├── core/
│   ├── Autoloader.php                # PSR-4 style spl_autoload_register
│   ├── Router.php                    # Front-controller router (GET/POST)
│   └── BaseModel.php                 # <<abstract>> CRUD base class dengan PDO prepared statements
├── database/
│   ├── schema_mysql.sql              # Skema & seed data MySQL / MariaDB (XAMPP, Laragon, TiDB, Aiven)
│   ├── schema_postgres.sql           # Skema & seed data PostgreSQL (Neon, Railway, Render)
│   └── schema_sqlite.sql             # Referensi skema SQLite (auto-bootstrap oleh Database.php)
├── interfaces/
│   ├── HitungBiayaInterface.php      # Kontrak hitungBiaya(int $durasi): float
│   ├── PembayaranInterface.php       # Kontrak prosesBayar(): bool, getStatus(): string
│   └── ExportableInterface.php       # Kontrak exportToCSV(): string, exportToPDF(): string
├── exceptions/
│   ├── JadwalBentrokException.php    # Dilempar saat slot waktu sudah dipesan
│   ├── StokHabisException.php        # Dilempar saat jumlah sewa melebihi stok
│   └── ValidasiInputException.php    # Dilempar saat validasi input booking/form gagal
├── models/
│   ├── Akun.php                      # <<abstract>> Base user model (extends BaseModel)
│   ├── Admin.php                     # Extends Akun (kelolaLapangan, kelolaJadwal)
│   ├── Penyewa.php                   # Extends Akun (buatReservasi, updateProfile)
│   ├── Lapangan.php                  # <<abstract>> Implements HitungBiayaInterface
│   ├── LapanganVinyl.php             # Extends Lapangan (diskon persentase)
│   ├── LapanganSintetis.php          # Extends Lapangan (biaya perawatan tetap)
│   ├── Jadwal.php                    # Cek ketersediaan & penguncian slot waktu
│   ├── Reservasi.php                 # Transaksi booking & pembatalan atomik
│   ├── Perlengkapan.php              # Inventaris & pengurangan/pemulihan stok
│   ├── DetailSewa.php                # Kelas asosiasi Reservasi & Perlengkapan
│   └── Pembayaran.php                # Implements PembayaranInterface
├── controllers/
│   ├── HomeController.php            # Beranda & katalog lapangan
│   ├── BookingController.php         # Cek slot, tambah perlengkapan, checkout transaksi
│   ├── RiwayatController.php         # Dashboard penyewa, E-Ticket QR, pembatalan
│   └── AdminController.php           # KPI Admin, kelola lapangan/stok, export CSV & PDF
├── views/                            # Server-rendered PHP views + Tailwind CSS
├── public/
│   ├── index.php                     # Entry point utama PHP
│   └── assets/js/app.js              # Interaksi UI & notifikasi toast
├── composer.json                     # Konfigurasi ekstensi PHP & PSR-4
└── vercel.json                       # Routing Vercel ke public/index.php
```

---

## Pilihan Penyimpanan Data (Alternatif Selain Supabase)

### Opsi 1 — SQLite Lokal (Paling Praktis, Zero-Config)
Tidak perlu install server database. Cukup pastikan ekstensi `pdo_sqlite` aktif di PHP:
```env
DB_CONNECTION="sqlite"
```
Saat aplikasi dibuka pertama kali, `config/Database.php` otomatis membuat file `database/futsal_uin.sqlite` beserta seluruh tabel dan data awal.

### Opsi 2 — MySQL / MariaDB (XAMPP, Laragon, Aiven, TiDB Cloud, cPanel)
1. Buat database `futsal_uin` dan impor `database/schema_mysql.sql` lewat **phpMyAdmin**, **HeidiSQL**, atau CLI:
   ```bash
   mysql -u root -p < database/schema_mysql.sql
   ```
2. Atur file `.env`:
   ```env
   DB_CONNECTION="mysql"
   DB_HOST="127.0.0.1"
   DB_PORT="3306"
   DB_DATABASE="futsal_uin"
   DB_USERNAME="root"
   DB_PASSWORD=""
   ```

### Opsi 3 — Neon PostgreSQL / Railway / Render (Alternatif Cloud Gratis untuk Vercel)
1. Buat project di [Neon](https://neon.tech) atau [Railway](https://railway.app).
2. Jalankan isi `database/schema_postgres.sql` melalui SQL Editor / `psql`.
3. Tempel connection string ke `.env` atau **Vercel Environment Variables**:
   ```env
   DB_CONNECTION="pgsql"
   DATABASE_URL="postgresql://user:password@ep-xxx.aws.neon.tech/neondb?sslmode=require"
   ```

### Opsi 4 — File JSON Lokal (`storage/futsal_data.json`)
Jika tidak ingin memakai database SQL sama sekali, atur `DB_CONNECTION="json"`. Data otomatis disimpan ke `storage/futsal_data.json`.

---

## Menjalankan Secara Lokal (PHP 8.2+)

```bash
php -S localhost:8000 -t public
```

Buka `http://localhost:8000` di browser Anda.

---

## Deploy ke Vercel

1. Pastikan `vercel.json`, `api/index.php`, dan `composer.json` sudah ada di root repository.
2. Buat database gratis di **Neon (`neon.tech`)**, lalu jalankan isi file `database/schema_postgres.sql` di **SQL Editor** Neon.
3. Hubungkan repository ke **Vercel** (atau jalankan `vercel --prod`).
4. Di **Vercel Project Settings → Environment Variables**, tambahkan:
   - `DB_CONNECTION` = `pgsql`
   - `DATABASE_URL` = *Connection String* dari Neon (`postgresql://...?sslmode=require`)
5. Deploy ulang (*Redeploy*) agar environment variable aktif.
