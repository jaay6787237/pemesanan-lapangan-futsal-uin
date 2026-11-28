# FUTSAL UIN RADEN INTAN — Portal Reservasi & Autentikasi Arena

Sistem Penyewaan Lapangan Futsal & Portal Autentikasi Role-Based untuk **UIN Raden Intan Lampung** menggunakan **Native PHP 8.2+ OOP**, **PDO (`pgsql`) + Prepared Statements** ke **Neon Serverless PostgreSQL**, serta konfigurasi siap deploy ke **Vercel** (`vercel-php@0.7.3`).

---

## Fitur Autentikasi & Kontrol Akses (PHP OOP)

- **Sign In Pelanggan (`/login`)**: Login menggunakan `username` & `password`, opsi *Ingat Saya*, tombol intip kata sandi, tombol pengisian cepat akun demo (`sohib_futsal` / `Pelanggan2026!`), dan validasi peran `penyewa`.
- **Daftar Pelanggan Baru (`/register`)**: Registrasi akun baru dengan validasi unik `username` & `email`, pengukur kekuatan kata sandi (*live strength meter*), dan hashing `PASSWORD_BCRYPT`.
- **Portal Login Admin (`/admin/login`)**: Login khusus Administrator (`admin_uin` / `AdminUIN2026!`). Akun pelanggan biasa ditolak dengan `AutentikasiException`.
- **Dashboard Terproteksi**:
  - `/pelanggan/dashboard` — Profil pelanggan, pratinjau E-Ticket QR, pintasan booking, dan tombol Logout.
  - `/admin/dashboard` — Profil Admin (`hak_akses`), KPI arena, daftar pengguna terdaftar dari tabel `akun`, akses ke `/admin`, dan tombol Logout.
- **Status Koneksi Langsung**: Endpoint `/api/db-status` dan lencana status di footer (`Database: Neon PostgreSQL Terhubung`).

---

## Migrasi Database Neon PostgreSQL

Jalankan file migrasi idempoten **`neon/migrate_auth.sql`** pada **Neon SQL Editor** (aman dijalankan berulang kali):
1. Membuat / memperbarui tabel `akun` beserta kolom `username`, `role`, `hak_akses`, dan `no_hp`.
2. Membuat tabel arena (`lapangan`, `perlengkapan`, `jadwal`, `reservasi`, `detail_sewa`, `pembayaran`).
3. Mengisi akun demo dengan hash bcrypt standar PHP (`$2y$10$...`):
   - **Pelanggan**: `sohib_futsal` / `Pelanggan2026!`
   - **Admin**: `admin_uin` / `AdminUIN2026!`

---

## Deploy ke Vercel

1. Pastikan `DATABASE_URL` dari Neon (`postgresql://user:password@ep-xxx.region.aws.neon.tech/neondb?sslmode=require`) sudah ditambahkan pada **Vercel Project Settings → Environment Variables**.
2. Push ke repository GitHub yang terhubung dengan Vercel (atau jalankan `vercel --prod`).
3. Uji rute berikut setelah deploy:
   - `/api/db-status` → memastikan `"connected": true` dan `"mode": "neon_postgresql"`.
   - `/login`, `/register`, `/admin/login`.
