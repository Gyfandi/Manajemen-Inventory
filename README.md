# Inventory Gudang

**Tema:** sistem inventaris material gudang. Aplikasi web berbasis Laravel untuk mengelola material, kategori, supplier, transaksi material masuk/keluar, stok, dashboard berdasarkan role, dan laporan inventory.

Project UAS Pemrograman Web 2026/2027 Semester Ganjil.

## Arsitektur Singkat

```text
Browser (Blade + Alpine.js)
   |  Fetch API, cookie sesi + token CSRF
   v
Laravel REST API (/api) -> Middleware (Sanctum, akun aktif, role) -> Controller -> Eloquent -> MySQL
   ^
   |  Bearer token
Postman / klien lain
```

Dashboard, laporan, dan manajemen akun dirender di server (Blade). CRUD material, kategori, supplier, dan transaksi berjalan asinkron lewat Fetch API (`resources/js/crud.js`).

## ERD

```mermaid
erDiagram
    users ||--o| sekretaris : "profil"
    users ||--o| owner : "profil"
    users ||--o{ material_masuk : "mencatat"
    users ||--o{ material_keluar : "mencatat"
    categories ||--o{ materials : "mengelompokkan"
    suppliers |o--o{ materials : "memasok"
    materials ||--o{ material_masuk : "masuk"
    materials ||--o{ material_keluar : "keluar"

    users {
        bigint id PK
        string name
        string username UK
        string email UK
        enum role
    }
    sekretaris {
        bigint id PK
        bigint user_id FK
        enum status
    }
    owner {
        bigint id PK
        bigint user_id FK
        string jabatan
        enum status
    }
    categories {
        bigint id PK
        string nama_kategori UK
    }
    suppliers {
        bigint id PK
        string nama_supplier
    }
    materials {
        bigint id PK
        string kode_material UK
        string nama_material
        bigint kategori_id FK
        bigint supplier_id FK
        int stok
        string satuan
    }
    material_masuk {
        bigint id PK
        bigint material_id FK
        bigint user_id FK
        date tanggal
        int jumlah
        decimal harga_satuan
        decimal total_harga
    }
    material_keluar {
        bigint id PK
        bigint material_id FK
        bigint user_id FK
        date tanggal
        int jumlah
        decimal harga_satuan
        decimal total_harga
    }
```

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

1. Nyalakan MySQL (Laragon: **Start All**) dan buat database `inventory`.
2. Jalankan:

```bash
git clone https://github.com/Gyfandi/Manajemen-Inventory.git
cd Manajemen-Inventory
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

3. Buka `http://127.0.0.1:8000`.

`--seed` juga mengisi contoh supplier, kategori, material, dan transaksi. Akun hanya bisa dihapus oleh admin.

Di Git Bash, ganti `copy` dengan `cp`. Sesuaikan `DB_*` di `.env` bila perlu, dan pastikan `APP_LOCALE=id`. Jangan commit file `.env`.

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

Base URL: `http://127.0.0.1:8000/api`. Kirim header `Accept: application/json`. Login:

```json
POST /api/login
{ "username": "admin", "password": "password" }
```

Gunakan token dari respons sebagai header `Authorization: Bearer <token>`. Login dibatasi 5 kali per menit.

| Method | Endpoint | Role | Fungsi |
|---|---|---|---|
| POST | `/login` | publik | Ambil token |
| GET | `/me` | semua | Data akun aktif |
| POST | `/logout` | semua | Hapus token |
| GET, POST | `/categories` | admin | Daftar, tambah kategori |
| GET, PUT, DELETE | `/categories/{id}` | admin | Detail, ubah, hapus |
| GET, POST | `/suppliers` | admin | Daftar, tambah supplier |
| GET, PUT, DELETE | `/suppliers/{id}` | admin | Detail, ubah, hapus |
| GET, POST | `/materials` | admin | Daftar, tambah material |
| GET, PUT, DELETE | `/materials/{id}` | admin | Detail, ubah, hapus |
| GET | `/material-options` | sekretaris | Pilihan material dan stok |
| GET, POST | `/material-masuk` | sekretaris | Daftar, catat barang masuk |
| GET, PUT, DELETE | `/material-masuk/{id}` | sekretaris | Detail, ubah, hapus |
| GET, POST | `/material-keluar` | sekretaris | Daftar, catat barang keluar |
| GET, PUT, DELETE | `/material-keluar/{id}` | sekretaris | Detail, ubah, hapus |

Daftar data mendukung `?search=`, `?page=`, dan `?per_page=` (maksimum 100). Kode status: `200`, `201`, `401`, `403`, `404`, `422`, `429`.

Detail field: [API Master Data](docs/API-MASTER-DATA.md) dan [API Transaksi](docs/API-TRANSAKSI.md). Koleksi Postman: `Manajemen-Inventory.postman_collection.json` (Import, lalu **Run collection** pada database yang sudah di-seed; koleksi ini menambah data uji).

## Pengujian

```bash
php artisan test
```

Tes mencakup alur CRUD master data dan transaksi, perhitungan stok, validasi transaksi, pembatasan role, dashboard, filter laporan, ekspor CSV, dan API Sanctum.
