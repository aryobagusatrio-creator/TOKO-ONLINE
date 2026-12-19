# TokoOnline — Web Programming II

Aplikasi studi kasus UBSI berdasarkan materi 0407-P01 s.d. 0407-P16. Fokus: Laravel 12, MVC, Authentication, CRUD master data, join tabel, upload foto dan laporan. Katalog publik ditambahkan sebagai pelengkap. Produk contoh bertema gadget dan aksesori.

## Menjalankan di MacBook (Docker Desktop)

Ekstrak ZIP, buka folder TokoOnline di VS Code, pastikan Docker Desktop aktif. Jalankan di terminal:

```sh
docker compose up -d --build
docker compose logs -f app
```

- Katalog: http://localhost:8000
- Login admin: http://localhost:8000/backend/login
- Database MySQL: db_tokoonline
- Jika port 8000 digunakan aplikasi lain, ubah port compose.yaml menjadi 8001:8000 dan APP_URL menjadi http://localhost:8001.
- Setelah edit kode, jalankan ulang docker compose up -d --build.
- Berhenti: docker compose down. Volume menyimpan data dan foto.
- Jangan menggunakan docker compose down -v kecuali ingin menghapus seluruh data.

## Akun demo

| Role | Email | Password |
|---|---|---|
| Super Admin | admin@gmail.com | P@55word |
| Admin | staff@gmail.com | P@55word |

Role 0 = Admin, 1 = Super Admin, 2 = Customer (sesuai blueprint). Status 0 = tidak aktif, 1 = aktif. Customer tidak memiliki akses panel admin. Kredensial hanya untuk simulasi lokal.

## Alternatif: Laragon/XAMPP atau PHP lokal

Persyaratan: PHP 8.2 atau lebih baru, Composer 2, ekstensi PDO MySQL, mbstring, GD (JPEG dan WebP), XML, DOM, ZIP, cURL, OpenSSL. Buat database MySQL kosong db_tokoonline melalui phpMyAdmin.

```sh
composer install
Copy-Item .env.example .env
php artisan key:generate
```

Sesuaikan DB_HOST, DB_PORT, DB_USERNAME dan DB_PASSWORD di .env. Default sesuai materi: 127.0.0.1, 3306, root, password kosong. Perintah `laravel -v` hanya tersedia jika Laravel Installer global dipasang; proyek ini dijalankan dengan `php artisan`.

```sh
php artisan migrate --seed
php artisan serve
```

Tidak membutuhkan npm atau Vite; aset UI disimpan lokal.

## Pengujian

```sh
docker compose exec app php artisan test
# atau, pada PHP lokal
php artisan test
```

PHPUnit memakai SQLite in-memory sehingga tidak menghapus database MySQL. Ekstensi pdo_sqlite harus tersedia.

## Modul

- Authentication: login, validasi, status akun, role, logout dan middleware.
- Beranda: ringkasan user, kategori, produk dan stok.
- User: tambah, ubah, hapus, foto, status, peran, validasi, avatar.
- Kategori: CRUD data master, proteksi penghapusan ketika masih digunakan.
- Produk: relasi kategori/user, harga, berat, stok, status, CKEditor, foto utama, preview, thumbnail, foto tambahan dan CRUD.
- Laporan user dan produk: filter tanggal pembuatan, tampilan cetak, simpan PDF melalui fitur print browser.
- Katalog: pencarian, filter kategori, detail, galeri foto. Hanya produk aktif ditampilkan.

## Catatan

Slide materi merujuk modul lengkap dan Matrix Admin Bootstrap 4, tetapi tidak menyertakan source template/modul halaman yang direferensikan. Layout panel admin dibuat sendiri menggunakan Bootstrap 4 mengikuti struktur navigasi dan fungsi contoh. Tidak termasuk pembayaran, keranjang, transaksi atau pengiriman karena materi fokus pada CRUD, authentication, data master dan laporan.

Laravel 12 dan CKEditor versi demo digunakan untuk kesesuaian praktikum; proyek ini untuk penggunaan akademik lokal, bukan siap produksi. Sebelum publikasi diperlukan upgrade dependency, hapus kredensial demo, audit keamanan, APP_DEBUG=false, HTTPS, backup serta konfigurasi document root public.

Lihat docs/ untuk peta materi, desain basis data, pengujian, alur demo dan sumber aset.
