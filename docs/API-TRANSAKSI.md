# API Transaksi

Akses: hanya role `sekretaris`, header `Authorization: Bearer <token>`.

Saat ubah material keluar, `harga_satuan` yang dikosongkan, atau material yang diganti tanpa harga baru, memakai harga masuk terakhir.

| Method | Endpoint |
|---|---|
| GET, POST | `/api/material-masuk` |
| GET, PUT/PATCH, DELETE | `/api/material-masuk/{id}` |
| GET, POST | `/api/material-keluar` |
| GET, PUT/PATCH, DELETE | `/api/material-keluar/{id}` |

Body: `material_id`, `tanggal` (YYYY-MM-DD), `jumlah` (bilangan bulat >= 1), `harga_satuan`, `keterangan` (opsional).

- `harga_satuan` wajib untuk material masuk. Untuk material keluar boleh kosong: dipakai harga masuk terakhir.
- `total_harga` = `jumlah` x `harga_satuan`, dihitung server.
- Stok disimpan di `materials.stok`. Perubahan yang membuat stok negatif ditolak (422).
- Daftar mendukung `search` (kode/nama material), `page`, `per_page`.

## Pilihan material

`GET /api/material-options` (role `sekretaris`): daftar material beserta stok untuk dropdown form transaksi.
