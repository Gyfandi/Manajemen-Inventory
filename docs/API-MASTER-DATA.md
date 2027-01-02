# API Master Data

Semua endpoint berikut berada di bawah middleware `auth:sanctum`, `aktif`, dan `role:admin`. Kirim token hasil `POST /api/login` melalui header `Authorization: Bearer <token>`.

## Endpoint

| Method | Endpoint | Keterangan |
|---|---|---|
| GET | `/api/materials` | Daftar material |
| POST | `/api/materials` | Tambah material |
| GET | `/api/materials/{id}` | Detail material |
| PUT/PATCH | `/api/materials/{id}` | Ubah material |
| DELETE | `/api/materials/{id}` | Hapus material |
| GET | `/api/categories` | Daftar kategori |
| POST | `/api/categories` | Tambah kategori |
| GET | `/api/categories/{id}` | Detail kategori |
| PUT/PATCH | `/api/categories/{id}` | Ubah kategori |
| DELETE | `/api/categories/{id}` | Hapus kategori |
| GET | `/api/suppliers` | Daftar supplier |
| POST | `/api/suppliers` | Tambah supplier |
| GET | `/api/suppliers/{id}` | Detail supplier |
| PUT/PATCH | `/api/suppliers/{id}` | Ubah supplier |
| DELETE | `/api/suppliers/{id}` | Hapus supplier |

## Query daftar data

Semua endpoint `GET` koleksi mendukung:

- `search`: mencari data berdasarkan nama/kode dan kolom relevan.
- `page`: nomor halaman.
- `per_page`: jumlah data per halaman, minimum 1 dan maksimum 100 (default 15).

Contoh: `GET /api/materials?search=besi&page=1&per_page=10`.

Respons daftar menggunakan struktur pagination bawaan Laravel (`data`, `current_page`, `last_page`, `per_page`, dan metadata tautan).

## Field material

| Field | Wajib | Aturan |
|---|---|---|
| `kode_material` | Ya | String, maksimum 50 karakter, unik |
| `nama_material` | Ya | String, maksimum 150 karakter |
| `kategori_id` | Ya | ID kategori yang tersedia |
| `supplier_id` | Tidak | ID supplier yang tersedia atau `null` |
| `stok` | Tidak boleh dikirim | Material baru mulai dari 0. Stok hanya berubah lewat transaksi (422 jika dikirim) |
| `satuan` | Ya | String, maksimum 30 karakter |
| `deskripsi` | Tidak | String atau `null` |

Respons material menyertakan objek relasi `kategori` dan `supplier`.

## Field kategori

- `nama_kategori`: wajib, string, maksimum 100 karakter, unik.
- `deskripsi`: opsional, string atau `null`.

Kategori yang masih dipakai material tidak dapat dihapus (HTTP 422).

## Field supplier

- `nama_supplier`: wajib, string, maksimum 255 karakter.
- `telepon`: opsional, string, maksimum 20 karakter.
- `email`: opsional, format email, maksimum 255 karakter.
- `alamat`: opsional, string.
- `kontak_person`: opsional, string, maksimum 255 karakter.

Supplier yang masih dipakai material tidak dapat dihapus (HTTP 422).

## Status respons

- `200`: berhasil mengambil, mengubah, atau menghapus data.
- `201`: data berhasil dibuat.
- `401`: token tidak ada/tidak valid.
- `403`: role bukan admin atau akun tidak aktif.
- `404`: resource tidak ditemukan.
- `422`: validasi gagal atau data master masih digunakan.

Validasi gagal mengikuti format Laravel: `{ "message": "...", "errors": { ... } }`.
