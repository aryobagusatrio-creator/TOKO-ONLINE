# Portofolio implementasi Web Programming II

Proyek: TokoOnline — pengelolaan data toko online berbasis Laravel 10.

## Peta materi

| Minggu | Materi | Implementasi |
|---|---|---|
| 1 | Instalasi Laravel | Laravel 10, composer.json, Dockerfile, compose.yaml, .env.example |
| 2 | Controller, fungsi, route, view | routes/web.php, controllers, resources/views |
| 3 | Migration dan seeding | database/migrations, DatabaseSeeder |
| 4 | MVC dan CRUD | Model User, Kategori, Produk; resource controller |
| 5 | Authentication | LoginController, BackendAccess, validasi dan test |
| 6 | Template | Blade layout, Bootstrap 4, CSS, JS; struktur admin mengikuti contoh Matrix |
| 7 | DataTable dan form | DataTables, ImageHelper, SweetAlert, foto user, avatar |
| 8 | Integrasi | Login, dashboard dan data master terhubung |
| 9 | Manajemen data master | KategoriController dan CRUD kategori |
| 10 | Join tabel | Produk belongsTo Kategori dan User |
| 11 | Foto produk, CKEditor, CRUD | ProdukController, FotoProduk, detail, rich text tersanitasi, tambahan foto |
| 12 | Laporan | LaporanController: formUser/cetakUser dan formProduk/cetakProduk |
| 13–16 | Progres hingga final | UI responsif, PHPUnit, dokumentasi dan skenario demo |

## Logical Record Structure

- user (id PK, nama, email UNIQUE, role, status, password, hp, foto, remember_token, timestamps)
- kategori (id PK, nama_kategori UNIQUE, timestamps)
- produk (id PK, kategori_id FK, user_id FK, status, nama_produk, detail, harga, stok, berat, foto, timestamps)
- foto_produk (id PK, produk_id FK, foto, timestamps)

Relasi: user 1:N produk; kategori 1:N produk; produk 1:N foto_produk. Kategori atau user yang direferensikan tidak dapat dihapus. Foto tambahan mengikuti penghapusan produk. Password disimpan menggunakan hashing Laravel.

## Pengujian

PHP 8.4, Laravel 10, SQLite in-memory. Perintah: php artisan test.
Hasil: 8 test lulus, 78 assertion lulus.

| Skenario | Ekspektasi |
|---|---|
| Login kosong/format email salah/password salah | Ditolak, pesan validasi |
| Login aktif dengan password benar | Masuk dashboard |
| Login nonaktif/customer | Ditolak |
| Logout | Session berakhir |
| Dashboard tanpa login | Redirect login |
| CRUD user | Tambah, ubah, hapus; akun sendiri terlindungi |
| CRUD kategori | Data berubah; kategori terpakai terlindungi |
| CRUD produk | Data tersimpan, foto dan harga dapat diubah serta dihapus |
| Foto tambahan | Upload dan hapus berhasil |
| Laporan | Hasil sesuai periode, rentang tanggal salah ditolak |
| Katalog | Pencarian berfungsi, produk nonaktif tidak dapat diakses |

Tests/Feature/TokoOnlineTest.php berisi pengujian fungsional untuk dijalankan ulang. Docker/MySQL belum diuji langsung karena Docker tidak tersedia di lingkungan pembuat.

## Alur demonstrasi

1. Buka katalog, cari dan filter produk, buka detail.
2. Buka Panel Admin, coba login salah dan benar.
3. Tambah user, ubah status dan lihat pencarian DataTable.
4. Tambah kategori, ubah nama.
5. Tambah produk dengan foto dan kategori, ubah detail dan stok, tambah foto.
6. Tunjukkan produk aktif pada katalog.
7. Cetak laporan user dan produk sesuai rentang tanggal.
8. Logout dan tunjukkan akses dashboard terproteksi.

## Kesimpulan

Praktik MVC, basis data relasional, validasi, autentikasi, reusable Blade, library UI, upload gambar, laporan dan pengujian. Transaksi penjualan tidak termasuk cakupan materi.

## Bukti tampilan

Folder screenshots berisi tangkapan layar asli hasil render aplikasi di Chromium: katalog desktop dan mobile, dashboard, DataTable produk, dan form produk dengan CKEditor. Login admin, pemuatan katalog, DataTable, serta CKEditor berhasil diperiksa tanpa error JavaScript pada alur tersebut.
