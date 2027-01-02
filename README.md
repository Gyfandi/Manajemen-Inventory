# Inventory Gudang

Aplikasi web berbasis Laravel untuk mengelola material, kategori, supplier, transaksi material masuk/keluar, stok, dashboard berdasarkan role, dan laporan inventory.

## Teknologi

- PHP 8.3 atau lebih baru
- Laravel 13
- Laravel Sanctum (autentikasi API berbasis token)
- Tailwind CSS 3 + Alpine.js + Vite
- Mysql

## Kebutuhan

- PHP 8.3+
- Composer
- Node.js dan npm
- Ekstensi PHP standar untuk Laravel dan database yang digunakan

## Menjalankan Aplikasi

```bash
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

Pada PowerShell, salin konfigurasi dengan:

```powershell
Copy-Item .env.example .env
```

Ubah konfigurasi `DB_*` di `.env` apabila menggunakan database selain SQLite. Jangan pernah membagikan file `.env`, token API, atau kredensial produksi ke repositori.

## Cara Login dan Akun Demo

Autentikasi aplikasi (web maupun API `POST /api/login`) menggunakan **Username** dan **Password**, bukan email.

Sumber verifikasi: `app/Http/Requests/Auth/LoginRequest.php`, `app/Http/Controllers/Api/AuthController.php`, dan `database/seeders/UserSeeder.php`.

Setelah menjalankan `php artisan migrate --seed`, akun demo berikut tersedia (seluruh password default: `password`):

| Role | Username | Password | Email (informasi profil) |
|---|---|---|---|
| Admin | `admin` | `password` | `admin@inventory.com` |
| Sekretaris | `sekretaris` | `password` | `sekretaris@inventory.com` |
| Owner | `owner` | `password` | `owner@inventory.com` |

Catatan:

- Segera ganti password akun demo sebelum aplikasi digunakan pada lingkungan bersama atau produksi.
- Akun sekretaris dengan status `nonaktif` tidak dapat login sampai diaktifkan kembali oleh Admin.

## Fitur

- Dashboard Admin, Sekretaris, dan Owner dengan ringkasan stok, nilai transaksi bulan berjalan, transaksi terbaru, dan peringatan stok rendah (stok <= 5).
- CRUD master data (material, kategori, supplier, user, sekretaris, owner) sesuai hak akses.
- Transaksi material masuk dan keluar yang memperbarui stok secara otomatis serta menghitung nilai transaksi di server.
- Validasi agar stok tidak bernilai negatif saat transaksi keluar atau perubahan data.
- Laporan transaksi dengan filter rentang tanggal, filter jenis transaksi, ringkasan nilai, dan ekspor CSV.
- REST API dengan autentikasi token Sanctum untuk master data dan transaksi.
- Antarmuka responsif (desktop, tablet, dan mobile) dengan logo geometris **Inventory Gudang**, dialog konfirmasi hapus, status validasi, state kosong, dan indikator proses kirim formulir.

## Hak Akses Web

| Role | Fitur Utama |
|---|---|
| Admin | Dashboard, manajemen material, kategori, supplier, user, sekretaris, owner, dan profil |
| Sekretaris | Dashboard operasional, input dan pengelolaan transaksi material masuk/keluar, laporan, ekspor CSV, dan profil |
| Owner | Dashboard ringkasan, laporan, ekspor CSV, manajemen profil owner miliknya, dan profil |

## API

Login API tersedia di `POST /api/login` dengan body JSON:

```json
{
  "username": "admin",
  "password": "password"
}
```

Gunakan token dari respons sebagai header `Authorization: Bearer <token>` untuk mengakses endpoint lain:

- [Dokumentasi API Master Data](docs/API-MASTER-DATA.md)
- [Dokumentasi API Transaksi](docs/API-TRANSAKSI.md)

Pembatasan akses API:

- Master data (`/api/materials`, `/api/categories`, `/api/suppliers`): hanya role `admin`.
- Transaksi (`/api/material-masuk`, `/api/material-keluar`): hanya role `sekretaris`.
- Respons validasi menggunakan HTTP 422.

## Pengujian

```bash
php artisan test
```

Tes mencakup alur CRUD master data dan transaksi, perhitungan stok, validasi transaksi, pembatasan role, dashboard, filter laporan, ekspor CSV, dan API Sanctum.

## Frontend dan Integrasi API

Halaman material, kategori, supplier, dan material masuk/keluar melakukan CRUD, pencarian, dan pagination lewat Fetch API ke `/api` (`resources/js/crud.js`). Halaman web memakai sesi login Sanctum dan token CSRF; klien luar seperti Postman memakai Bearer token. Jalankan `npm run build` setelah mengambil perubahan frontend.
