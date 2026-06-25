<p align="center"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></p>

# AMEDA POS

Aplikasi **Point of Sale (POS)** berbasis web untuk toko retail kecil-menengah (toko kelontong) yang dibangun menggunakan Laravel 12, Tailwind CSS v4, Alpine.js, dan MySQL.

## Fitur

- **Dashboard** — Ringkasan pendapatan hari ini, jumlah transaksi, grafik penjualan 7 hari, dan 5 produk terlaris.
- **POS / Kasir** — Antar muka kasir cepat dengan grid produk, filter kategori, pencarian nama/barcode, scanner barcode, keranjang belanja, pembayaran Tunai (dengan hitung kembalian) dan QRIS, serta cetak ulang struk PDF.
- **Manajemen Produk** — CRUD produk, barcode otomatis (format YYMMDD + 5 digit random), cetak barcode (SVG), indikator stok menipis (stok <= 5).
- **Manajemen Kategori** — CRUD kategori dengan jumlah produk, proteksi hapus kategori yang masih memiliki produk.
- **Riwayat Transaksi** — Daftar transaksi dengan filter tanggal, detail modal, unduh struk PDF.
- **Laporan Penjualan** — Laporan rekap dengan filter tanggal, total transaksi, total pendapatan, total tunai, total transfer.
- **API RESTful** — Endpoint JSON untuk integrasi dengan aplikasi lain (dilindungi Sanctum).
- **Manajemen Stok** — Catat perubahan stok (masuk, keluar, rusak, penyesuaian) melalui tabel `stock_logs`.

## Teknologi

| Bagian       | Teknologi                                    |
| ------------ | -------------------------------------------- |
| **Backend**  | Laravel 12, PHP ^8.2                         |
| **Database** | MySQL                                        |
| **Frontend** | Blade + Alpine.js ^3.15.12                   |
| **CSS**      | Tailwind CSS v4                              |
| **Build**    | Vite ^7                                      |
| **Auth API** | Laravel Sanctum                              |
| **PDF**      | barryvdh/laravel-dompdf                      |
| **Barcode**  | picqer/php-barcode-generator (Code 128, SVG) |

## Persyaratan Sistem

- PHP ^8.2
- Composer
- Node.js & NPM
- MySQL 8.x
- Extensi PHP: `BCMath`, `Ctype`, `Fileinfo`, `JSON`, `Mbstring`, `OpenSSL`, `PDO`, `Tokenizer`, `XML`, `GD` (untuk barcode)

## Instalasi

```bash
# Clone repositori
git clone <repo-url> ameda-pos
cd ameda-pos

# Install dependensi PHP
composer install

# Install dependensi frontend
npm install

# Salin file environment
cp .env.example .env
# - atau di Windows: copy .env.example .env

# Generate key aplikasi
php artisan key:generate

# Konfigurasi database di .env:
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=pos_app
# DB_USERNAME=root
# DB_PASSWORD=

# Jalankan migrasi dan seeder
php artisan migrate --seed

# Compile asset frontend (dev)
npm run dev

# Jalankan server
php artisan serve
```

Buka `http://localhost:8000` di browser.

## Akun Demo

| Role      | Email             | Password   |
| --------- | ----------------- | ---------- |
| **Admin** | `admin@ameda.com` | `password` |
| **Kasir** | `kasir@ameda.com` | `password` |

## Role Pengguna

- **Admin** — Akses penuh ke semua fitur (dashboard, POS, produk, kategori, transaksi, laporan).
- **Kasir** — Hanya akses ke halaman POS dan dashboard.

## Struktur Database

| Tabel                 | Keterangan                                |
| --------------------- | ----------------------------------------- |
| `users`               | Pengguna (admin/kasir)                    |
| `categories`          | Kategori produk (UUID)                    |
| `products`            | Produk dengan barcode, stok, harga (UUID) |
| `stock_logs`          | Riwayat perubahan stok (UUID)             |
| `transactions`        | Transaksi penjualan (UUID)                |
| `transaction_details` | Item per transaksi (UUID)                 |

Semua tabel bisnis menggunakan **UUID** sebagai primary key.

## Arsitektur

- **Repository Pattern** — Pemisahan akses data melalui `App\Repositories\*`
- **Service Layer** — Logika bisnis di `App\Services\*` (ProductService, TransactionService, ReportService)
- **Policy** — Otorisasi berbasi policy (ProductPolicy)
- **Gates** — Gate `admin-access` untuk routing
- **API Resources** — Transformasi response API (ProductResource, TransactionResource)

## API

Semua endpoint API dilindungi token Sanctum.

```
POST   /api/auth/login               # Login, dapatkan token
POST   /api/auth/logout              # Logout
GET    /api/user                      # Info pengguna saat ini
GET    /api/dashboard/stats           # Statistik dashboard
GET    /api/products                  # Daftar produk
POST   /api/products                  # Tambah produk
GET    /api/products/{id}             # Detail produk
PUT    /api/products/{id}             # Update produk
DELETE /api/products/{id}             # Hapus produk
POST   /api/transactions              # Buat transaksi
GET    /api/transactions/{id}         # Detail transaksi
GET    /api/transactions/{id}/pdf     # Unduh struk PDF
GET    /api/reports                   # Laporan penjualan
```

## Lisensi

Proyek ini menggunakan lisensi [MIT](https://opensource.org/licenses/MIT).
