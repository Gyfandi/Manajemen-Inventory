<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Material;
use App\Models\MaterialMasuk;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

// Logika bersama Material Masuk dan Material Keluar.
abstract class TransaksiController extends Controller
{
    /** @var class-string<Model> */
    protected string $model;

    // +1 menambah stok (masuk), -1 mengurangi stok (keluar).
    protected int $arah;

    protected string $label;

    public function index(Request $request): JsonResponse
    {
        $search = trim((string) $request->query('search', ''));
        $perPage = min(max((int) $request->query('per_page', 15), 1), 100);

        $data = $this->model::query()
            ->with($this->relasi())
            ->when($search !== '', fn ($query) => $query->whereHas('material', fn ($material) => $material
                ->where('kode_material', 'like', "%{$search}%")
                ->orWhere('nama_material', 'like', "%{$search}%")))
            ->latest('tanggal')
            ->latest('id')
            ->paginate($perPage);

        return response()->json($data);
    }

    public function show(int $id): JsonResponse
    {
        return response()->json(['data' => $this->model::with($this->relasi())->findOrFail($id)]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $this->validasi($request);

        $transaksi = DB::transaction(function () use ($data, $request) {
            $data['harga_satuan'] ??= $this->hargaTerakhir($data['material_id']);
            $data['total_harga'] = round($data['jumlah'] * $data['harga_satuan'], 2);
            $data['user_id'] = $request->user()->id;

            $this->ubahStok([$data['material_id'] => $this->arah * $data['jumlah']]);

            return $this->model::create($data);
        });

        return response()->json([
            'message' => "{$this->label} berhasil dicatat.",
            'data' => $transaksi->load($this->relasi()),
        ], 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $data = $this->validasi($request, true);

        $transaksi = DB::transaction(function () use ($data, $id) {
            $transaksi = $this->model::lockForUpdate()->findOrFail($id);

            $materialLama = $transaksi->material_id;
            $materialBaru = (int) ($data['material_id'] ?? $materialLama);
            $jumlah = (int) ($data['jumlah'] ?? $transaksi->jumlah);
            $harga = $data['harga_satuan'] ?? $transaksi->harga_satuan;

            // Keluar: harga dikosongkan, atau material diganti tanpa mengetik harga baru
            // (form edit masih membawa harga lama) -> pakai harga masuk terakhir.
            if ($this->arah === -1) {
                $kosong = array_key_exists('harga_satuan', $data) && $data['harga_satuan'] === null;
                $gantiMaterial = $materialBaru !== (int) $materialLama
                    && (float) $harga === (float) $transaksi->harga_satuan;

                if ($kosong || $gantiMaterial) {
                    $harga = $data['harga_satuan'] = $this->hargaTerakhir($materialBaru);
                }
            }

            // Batalkan pengaruh data lama, lalu terapkan data baru.
            $selisih = [$materialLama => -$this->arah * $transaksi->jumlah];
            $selisih[$materialBaru] = ($selisih[$materialBaru] ?? 0) + $this->arah * $jumlah;
            $this->ubahStok($selisih);

            $transaksi->update([...$data, 'total_harga' => round($jumlah * $harga, 2)]);

            return $transaksi;
        });

        return response()->json([
            'message' => "{$this->label} berhasil diperbarui.",
            'data' => $transaksi->fresh($this->relasi()),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        DB::transaction(function () use ($id) {
            $transaksi = $this->model::lockForUpdate()->findOrFail($id);

            $this->ubahStok([$transaksi->material_id => -$this->arah * $transaksi->jumlah]);
            $transaksi->delete();
        });

        return response()->json(['message' => "{$this->label} berhasil dihapus."]);
    }

    private function validasi(Request $request, bool $ubah = false): array
    {
        $wajib = $ubah ? ['sometimes', 'required'] : ['required'];

        // Harga barang masuk wajib diisi. Harga keluar boleh kosong (pakai harga masuk terakhir).
        $harga = match (true) {
            $this->arah === 1 => $wajib,
            $ubah => ['sometimes', 'nullable'],
            default => ['nullable'],
        };

        return $request->validate([
            'material_id' => [...$wajib, 'integer', 'exists:materials,id'],
            'tanggal' => [...$wajib, 'date_format:Y-m-d'],
            'jumlah' => [...$wajib, 'integer', 'min:1', 'max:1000000'],
            'harga_satuan' => [...$harga, 'numeric', 'decimal:0,2', 'min:0', 'max:1000000000'],
            'keterangan' => ['sometimes', 'nullable', 'string', 'max:1000'],
        ]);
    }

    private function hargaTerakhir(int $materialId): string
    {
        $harga = MaterialMasuk::where('material_id', $materialId)
            ->latest('tanggal')
            ->latest('id')
            ->value('harga_satuan');

        if ($harga === null) {
            throw ValidationException::withMessages([
                'harga_satuan' => 'Belum ada harga masuk untuk material ini, isi harga_satuan.',
            ]);
        }

        return (string) $harga;
    }

    /** @param array<int, int> $selisih [material_id => perubahan stok] */
    private function ubahStok(array $selisih): void
    {
        ksort($selisih); // urutan kunci tetap, mencegah deadlock

        foreach ($selisih as $materialId => $perubahan) {
            $material = Material::lockForUpdate()->findOrFail($materialId);
            $stokBaru = $material->stok + $perubahan;

            if ($stokBaru < 0) {
                throw ValidationException::withMessages([
                    'jumlah' => "Stok {$material->nama_material} tidak cukup (tersedia {$material->stok}).",
                ]);
            }

            $material->forceFill(['stok' => $stokBaru])->save();
        }
    }

    private function relasi(): array
    {
        return ['material:id,kode_material,nama_material,satuan,stok', 'user:id,name'];
    }
}
