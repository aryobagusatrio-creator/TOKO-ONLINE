# TokoOnline — Web Programming II

Aplikasi marketplace berbasis **Laravel 12** (studi kasus UBSI Web Programming II, 0407-P01 s.d. 0407-P16) yang mencakup katalog publik, autentikasi multi-role (User/Customer & Admin/Petugas), sistem pembayaran (simulasi), serta dashboard admin lengkap untuk pengelolaan produk, stok, riwayat transaksi, dan log aktivitas.

## Fitur Utama

### 1. Katalog Publik (Frontend)
- Pencarian produk berdasarkan nama & filter kategori.
- Halaman detail produk dengan galeri foto, stok, dan berat.
- Tombol **Login** di header (otomatis berubah menjadi nama pengguna + tombol **Keluar**, serta pintasan **Halaman Petugas** khusus untuk admin/petugas).

### 2. Autentikasi & Register
- **Register Customer** (`/backend/register` atau `/register`): form pendaftaran berisi **Nama**, **Gmail**, **Password** (min. 8 karakter), **No. Telp** (10–13 digit), dan **Alamat**. Akun baru otomatis ber-role `2` (Customer).
- **Login Terpadu** (`/backend/login` atau `/login`): otomatis mengarahkan berdasarkan role:
  - **User / Customer (`role = 2`)** → katalog publik (`/`), atau kembali ke halaman pembayaran produk yang sebelumnya diklik.
  - **Petugas / Admin (`role = 0 / 1`)** → **Dashboard Admin** (`/backend/beranda`).
- **Logout**: `POST /logout` (customer → `/`) dan `POST /backend/logout` (petugas → `/backend/login`).

### 3. Sistem Pembayaran / Checkout (Simulasi)
- Wajib login menggunakan **akun User (`role = 2`)**. Jika belum login, pengguna otomatis diarahkan ke halaman login dengan notifikasi *"Silakan login ke akun user terlebih dahulu untuk melakukan pembayaran."*
- Di halaman `/produk/{produk}/bayar` tersedia:
  - Pengaturan **jumlah beli** (maksimal sesuai stok).
  - **Alamat pengiriman** (otomatis terisi dari akun user yang login).
  - **Proteksi kerusakan** opsional (`+ Rp 15.000`).
  - **Opsi pengiriman**: **Instant** (`1–3 jam`, Rp 35.000), **Same Day** (`Tiba hari ini`, Rp 20.000), dan **Reguler** (`2–4 hari kerja`, Rp 10.000).
  - **Metode pembayaran**: **Transfer ATM / Virtual Account** (BCA, BNI, BRI, Mandiri) dan **QRIS** (simulasi).
- Halaman instruksi pembayaran `/pembayaran/{kode}` dilengkapi tombol **Konfirmasi Sudah Bayar (Simulasi)**. Saat dikonfirmasi, status berubah menjadi `sudah_dibayar`, waktu bayar (`paid_at`) dicatat, dan transaksi otomatis masuk ke **Riwayat Transaksi** di dashboard admin.
- Stok produk otomatis berkurang di dalam `DB::transaction()` dengan `lockForUpdate()`.

### 4. Dashboard Admin (`/backend/beranda`)
- **6 Kartu KPI**: Total Pendapatan, Transaksi (sudah dibayar & menunggu), Total Stok Produk, Stok Menipis/Habis (`≤ 5` unit), Total User (customer & petugas), dan Kategori.
- **Peringatan Stok Menipis / Habis** dengan form **Restock Cepat** langsung dari dashboard.
- **Distribusi Stok per Kategori** dengan indikator progress bar.
- **Produk & Stok** (`/backend/produk`): CRUD produk, upload foto utama & galeri foto tambahan, indikator status stok (`Habis`, `Menipis`, `Aman`), serta **Update Stok Cepat** (`+`, `−`, `=`). Produk yang sudah memiliki pesanan tidak dapat dihapus agar riwayat transaksi tetap utuh.
- **Kategori** (`/backend/kategori`): CRUD data master kategori (diproteksi jika masih dipakai produk).
- **User & Customer** (`/backend/user`): CRUD akun user (termasuk kolom alamat), foto avatar, status, dan role.
- **Riwayat Transaksi** (`/backend/transaksi`): filter **Sudah Dibayar**, **Menunggu**, dan **Semua**, beserta ringkasan pendapatan.
- **Log Aktivitas** (`/backend/log-aktivitas`): mencatat otomatis aktivitas **Auth** (Register, Login, Logout), **Produk**, **Stok**, **Kategori**, **User**, dan **Transaksi**, lengkap dengan waktu, pengguna, deskripsi, IP, dan filter per modul.
- **Laporan User & Produk** (`/backend/laporan/formuser`, `/backend/laporan/formproduk`): filter tanggal dan tampilan siap cetak/PDF.

---

## Akun Demo

| Role | Nilai `role` | Nama | Email | Password | Akses |
| --- | --- | --- | --- | --- | --- |
| Super Admin | `1` | Administrator | `admin@gmail.com` | `P@55word` | Dashboard Admin penuh |
| Admin | `0` | Staff Toko | `staff@gmail.com` | `P@55word` | Dashboard Admin |
| Customer | `2` | *(daftar sendiri)* | *(via Register)* | *(min. 8 karakter)* | Katalog & Pembayaran |

> **Catatan keamanan password:** Jangan mengubah kolom `password` langsung sebagai teks biasa di phpMyAdmin karena Laravel memakai hash **Bcrypt**. Gunakan form ubah user di Dashboard Admin atau `php artisan tinker`.

---

## Struktur Tabel Database (`db_tokoonline`)

| Tabel | Fungsi |
| --- | --- |
| `user` | Akun pengguna (`nama`, `email`, `role`, `status`, `password`, `hp`, `alamat`, `foto`) |
| `kategori` | Master kategori produk |
| `produk` | Data produk, harga, stok, berat, status, foto utama |
| `foto_produk` | Galeri foto tambahan produk |
| `pesanan` | Data transaksi/checkout (`kode_pesanan`, alamat, `proteksi_kerusakan`, `opsi_pengiriman`, `metode_pembayaran`, `bank`, `total`, `status`, `paid_at`) |
| `log_aktivitas` | Rekam jejak aktivitas (`user_id`, `modul`, `aksi`, `deskripsi`, `ip_address`) |
| `migrations`, `password_reset_tokens`, `failed_jobs`, `personal_access_tokens` | Tabel bawaan Laravel |

---

## Cara Menjalankan

### Opsi A: XAMPP / Laragon / PHP Lokal
Persyaratan: PHP `8.2+`, Composer `2`, MySQL/MariaDB, ekstensi `pdo_mysql`, `mbstring`, `gd`, `xml`, `dom`, `zip`, `curl`, `openssl`.

1. Install dependency & siapkan `.env`:
   ```bash
   composer install
   Copy-Item .env.example .env
   php artisan key:generate
   ```
2. Sesuaikan koneksi database di `.env` (default XAMPP):
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_tokoonline
   DB_USERNAME=root
   DB_PASSWORD=
   ```
3. Siapkan database (pilih salah satu):
   - **Via Artisan** (buat database kosong `db_tokoonline` dulu di phpMyAdmin):
     ```bash
     php artisan migrate --seed
     ```
   - **Via SQL Dump**: import file `database/db_tokoonline.sql` di phpMyAdmin (sudah mencakup `CREATE DATABASE IF NOT EXISTS db_tokoonline` dan seluruh tabel terbaru).
4. Jalankan server:
   ```bash
   php artisan serve
   ```
5. Buka di browser:
   - Katalog publik: `http://localhost:8000`
   - Login / Register: `http://localhost:8000/backend/login` & `http://localhost:8000/backend/register`
   - Dashboard Admin (setelah login admin): `http://localhost:8000/backend/beranda`

### Opsi B: Docker Desktop
```bash
docker compose up -d --build
docker compose logs -f app
```
- Hentikan container dengan `docker compose down` (jangan gunakan `-v` kecuali ingin menghapus volume data).

---

## Pengujian
```bash
php artisan test
```
PHPUnit menggunakan SQLite in-memory sehingga tidak mengubah database MySQL lokal.

## Catatan
- Pembayaran **ATM Virtual Account** dan **QRIS** bersifat **simulasi akademik** (tidak terhubung ke payment gateway nyata).
- Sebelum digunakan di lingkungan produksi, ganti kredensial demo, set `APP_DEBUG=false`, gunakan HTTPS, serta lakukan backup dan audit keamanan.
