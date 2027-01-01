# Sistem Informasi POS & Manajemen Inventaris — Dipikir Karo Ngopi (DKN)

Aplikasi _Point of Sale_ (POS) dan manajemen inventaris berbasis web yang dibangun menggunakan **CodeIgniter 4** dan **MySQL** untuk studi kasus **Kedai Kopi Dipikir Karo Ngopi**.

## Fitur Utama

- **Autentikasi & Otorisasi Peran (RBAC)**
  - Login & Register akun pengguna berbasis _session_.
  - Proteksi rute otomatis menggunakan `AuthFilter` (`app/Filters/AuthFilter.php`):
    - Role **`admin`**: Akses penuh ke `/admin/*` (Dashboard, Kategori, Produk & Stok, Manajemen User) serta mode kasir (`/kasir/transaksi`).
    - Role **`kasir`**: Akses khusus operasional penjualan di `/kasir/*` (Transaksi, Riwayat, Cetak Struk).
- **Dashboard Admin / Owner**
  - Ringkasan omzet harian, omzet bulanan, dan jumlah transaksi hari ini.
  - Grafik pendapatan 7 hari terakhir dan daftar peringatan stok menipis (≤ 5).
- **Manajemen Data Master (CRUD)**
  - Kategori Produk (`/admin/kategori`)
  - Produk & Stok (`/admin/produk`)
  - Akun Pengguna (`/admin/users`)
- **Transaksi Kasir & Pemotongan Stok Otomatis**
  - Keranjang pesanan interaktif dengan perhitungan total dan kembalian _real-time_.
  - Validasi stok, keranjang kosong, dan kecukupan pembayaran tunai.
  - Penyimpanan aman menggunakan _database transaction_ (`$db->transStart()` & `$db->transComplete()`).
  - Pengurangan stok otomatis di tabel `products` setiap transaksi berhasil.
- **Riwayat Transaksi & Cetak Struk Thermal 58mm**
  - Daftar riwayat penjualan (`/kasir/riwayat`) lengkap dengan pencarian nomor struk/kasir.
  - Format cetak struk thermal 58mm berbasis CSS `@media print` (`/kasir/transaksi/struk/(:num)`).

## Teknologi yang Digunakan

- **Backend:** PHP 8.x (ekstensi aktif: `intl`, `mbstring`, `mysqli`), CodeIgniter 4
- **Database:** MySQL / MariaDB (`db_pos_dkn`)
- **Frontend:** HTML5, CSS3, Bootstrap, JavaScript
- **Dependency Manager:** Composer

## Struktur Direktori Utama

```text
app/
├── Config/              # Konfigurasi rute (Routes.php), filter, dan database
├── Controllers/
│   ├── Admin/           # CategoryController, DashboardController, ProductController, UserController
│   ├── Kasir/           # TransactionController
│   ├── AuthController.php
│   └── BaseController.php
├── Database/
│   ├── Migrations/      # 5 file migrasi tabel relasional
│   └── Seeds/           # InitialSeeder.php
├── Filters/
│   └── AuthFilter.php   # Middleware autentikasi & RBAC
├── Models/              # UserModel, CategoryModel, ProductModel, TransactionModel, TransactionDetailModel
└── Views/
    ├── admin/           # dashboard.php, kategori/, produk/, user/
    ├── auth/            # login.php, register.php
    ├── kasir/           # transaksi.php, riwayat.php, cetak_struk.php
    └── layouts/         # layout_admin.php, layout_kasir.php

```

## Instalasi & Menjalankan di Lokal

1. **Clone repositori**

   ```bash
   git clone https://github.com/gibranadipratama/sistem-pos-inventaris-ci4.git
   cd sistem-pos-inventaris-ci4
   ```

2. **Install dependensi**

   ```bash
   composer install
   ```

3. **Konfigurasi file `.env`**
   Salin `env.example` menjadi `.env`, lalu sesuaikan konfigurasi berikut:

   ```ini
   CI_ENVIRONMENT = development

   app.baseURL = 'http://localhost:8080/'

   database.default.hostname = localhost
   database.default.database = db_pos_dkn
   database.default.username = root
   database.default.password =
   database.default.DBDriver = MySQLi
   database.default.port = 3306
   ```

4. **Buat database, jalankan migrasi & seeder**
   Buat database kosong bernama `db_pos_dkn` di MySQL/phpMyAdmin, lalu jalankan:

   ```bash
   php spark migrate
   php spark db:seed InitialSeeder
   ```

5. **Jalankan server pengembangan**
   ```bash
   php spark serve
   ```
   Buka `http://localhost:8080/` di browser.

## Akun Demo (Default)

Setelah menjalankan `php spark db:seed InitialSeeder`, gunakan akun berikut untuk masuk:

| Role              | Username | Password   |
| :---------------- | :------- | :--------- |
| **Admin / Owner** | `admin`  | `admin123` |
| **Kasir**         | `kasir`  | `kasir123` |

## Konfigurasi Produksi (_Deployment_)

Sebelum diunggah ke server produksi:

- Ubah `CI_ENVIRONMENT = production` pada berkas `.env` agar _debug toolbar_ nonaktif.
- Sesuaikan `app.baseURL` ke domain/URL aktif serta kredensial database produksi.
- Pastikan _document root_ mengarah ke folder `public/` (atau sesuaikan `index.php` dan `.htaccess` untuk _shared hosting_).
- Pastikan direktori `writable/` memiliki izin tulis (_writable_).

## Tim Pengembang — Kelompok 3

Program Studi Teknik Informatika, **Institut Widya Pratama Pekalongan**  
Dosen Pengampu: **Taufikqurrohman, M.Kom**

| No  | NIM         | Nama Lengkap             | Peran                  |
| :-: | :---------- | :----------------------- | :--------------------- |
|  1  | 25.240.0009 | Gibran Adi Pratama       | Ketua / System Analyst |
|  2  | 25.240.0032 | Damar Jati Sufajar       | Backend Dev 1          |
|  3  | 25.240.0070 | Danar Rahman Darmawan    | Backend Dev 2          |
|  4  | 25.240.0018 | Muhammad Frilliant Ilyas | Frontend Dev 1         |
|  5  | 25.240.0055 | Agiel Prasetyo           | Frontend Dev 2         |
