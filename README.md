# Sistem Manajemen Inventory CV Wijaya Las

Aplikasi Laravel untuk mengelola material, kategori, supplier, transaksi material masuk/keluar, stok, dashboard berdasarkan role, dan laporan inventory.

## Kebutuhan

- PHP 8.3 atau lebih baru
- Composer
- Node.js dan npm
- SQLite (konfigurasi bawaan) atau database lain yang didukung Laravel

## Menjalankan aplikasi

```bash
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

Pada PowerShell, salin konfigurasi dengan `Copy-Item .env.example .env`. Ubah konfigurasi `DB_*` di `.env` jika memakai database selain SQLite.

Seeder menyediakan akun demo berikut (password: `password`): `admin@inventory.com`, `sekretaris@inventory.com`, dan `owner@inventory.com`. Ganti password akun sebelum penggunaan bersama.

## Fitur

- Dashboard Admin, Sekretaris, dan Owner dengan jumlah stok, nilai transaksi bulan berjalan, transaksi terbaru, dan peringatan stok rendah (stok ≤ 5).
- CRUD master data sesuai hak akses.
- Transaksi material masuk/keluar yang memperbarui stok dan menghitung nilai transaksi di server.
- Laporan transaksi dengan filter rentang tanggal dan jenis transaksi, serta ekspor CSV.
- API autentikasi token Sanctum, master data, dan transaksi.

## Hak akses web

| Role | Fitur utama |
|---|---|
| Admin | Manajemen pengguna, supplier, sekretaris, owner, material, kategori, transaksi, dashboard, laporan |
| Sekretaris | Input dan pengelolaan transaksi, dashboard, laporan |
| Owner | Dashboard ringkasan dan laporan |

## API

Login API tersedia di `POST /api/login`. Gunakan token dari respons sebagai `Authorization: Bearer <token>` untuk endpoint lain.

- [Dokumentasi API Master Data](docs/API-MASTER-DATA.md)
- [Dokumentasi API Transaksi](docs/API-TRANSAKSI.md)

API dibatasi berdasarkan role. Master data hanya untuk Admin, sedangkan transaksi hanya untuk Admin dan Sekretaris. Respons validasi menggunakan HTTP 422.

## Pengujian

```bash
php artisan test
```

Tes mencakup autentikasi, pembatasan role, CRUD master data/transaksi, perhitungan stok, validasi transaksi, dashboard, filter laporan, dan ekspor CSV.
