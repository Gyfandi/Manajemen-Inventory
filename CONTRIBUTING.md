# Aturan Kerja Tim

## Branch
- `main` hanya berisi kode yang sudah di-review. Jangan push langsung.
- Tiap anggota membuat branch dari `main` terbaru.
- Masuk ke `main` lewat Pull Request, di-review oleh Anggota 1.

| Anggota | Tugas | Branch |
|---|---|---|
| 1 | Auth, role, integrasi | `fitur/auth-api` |
| 2 | Material, Kategori, Supplier | `fitur/master-data` |
| 3 | Material Masuk dan Keluar | `fitur/transaksi` |
| 4 | Frontend CRUD dan form transaksi | `fitur/frontend` |
| 5 | Dashboard, laporan, QA, README | `fitur/dashboard-laporan` |


Sebelum membuat Pull Request, ambil perubahan terbaru:
`git pull origin main`

## Commit
Kecil dan jelas, contoh: `feat: tambah API kategori`, `fix: validasi stok keluar`.

## Pembagian file
| Anggota | Tugas | Lokasi utama |
|---|---|---|
| 1 | Auth, role, integrasi | `routes/api.php`, `app/Http/Middleware/` |
| 2 | Material, Kategori, Supplier | `routes/api/master.php` |
| 3 | Material Masuk dan Keluar | `routes/api/transaksi.php` |
| 4 | Frontend CRUD dan form transaksi | `resources/` |
| 5 | Dashboard, laporan, testing, README | `resources/`, `tests/` |

Controller API ada di `app/Http/Controllers/Api/`.

## Format API
- Autentikasi: header `Authorization: Bearer <token>` dari `POST /api/login`.
- Daftar data memakai `paginate()` bawaan Laravel, dengan query `search`, `page`, `per_page`.
- Tambah mengembalikan `201`; validasi gagal `422` dengan `{ "message", "errors" }`.
- `401` belum login, `403` role tidak berhak, `404` tidak ditemukan.

## Sebelum membuat Pull Request
Jalankan `php artisan test tests/Feature/Api`.
