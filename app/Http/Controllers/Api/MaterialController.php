<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Material;
use App\Models\MaterialKeluar;
use App\Models\MaterialMasuk;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MaterialController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $search = trim((string) $request->query('search', ''));
        $perPage = min(max((int) $request->query('per_page', 15), 1), 100);

        $materials = Material::query()
            ->with(['kategori:id,nama_kategori', 'supplier:id,nama_supplier'])
            ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search) {
                $query->where('kode_material', 'like', "%{$search}%")
                    ->orWhere('nama_material', 'like', "%{$search}%")
                    ->orWhere('satuan', 'like', "%{$search}%")
                    ->orWhereHas('kategori', fn ($kategori) => $kategori->where('nama_kategori', 'like', "%{$search}%"))
                    ->orWhereHas('supplier', fn ($supplier) => $supplier->where('nama_supplier', 'like', "%{$search}%"));
            }))
            ->latest('id')
            ->paginate($perPage);

        return response()->json($materials);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'kode_material' => ['required', 'string', 'max:50', 'unique:materials,kode_material'],
            'nama_material' => ['required', 'string', 'max:150'],
            'kategori_id' => ['required', 'integer', 'exists:categories,id'],
            'supplier_id' => ['nullable', 'integer', 'exists:suppliers,id'],
            // Material baru mulai dari 0, stok hanya berasal dari transaksi.
            'stok' => ['prohibited'],
            'satuan' => ['required', 'string', 'max:30'],
            'deskripsi' => ['nullable', 'string'],
        ], ['stok.prohibited' => 'Stok hanya bisa diubah lewat transaksi material masuk atau keluar.']);

        $data['stok'] = 0;
        $material = Material::create($data);

        return response()->json([
            'message' => 'Material berhasil ditambahkan.',
            'data' => $material->load(['kategori:id,nama_kategori', 'supplier:id,nama_supplier']),
        ], 201);
    }

    public function show(Material $material): JsonResponse
    {
        return response()->json([
            'data' => $material->load(['kategori:id,nama_kategori', 'supplier:id,nama_supplier']),
        ]);
    }

    public function update(Request $request, Material $material): JsonResponse
    {
        $data = $request->validate([
            'kode_material' => ['sometimes', 'required', 'string', 'max:50', Rule::unique('materials', 'kode_material')->ignore($material->id)],
            'nama_material' => ['sometimes', 'required', 'string', 'max:150'],
            'kategori_id' => ['sometimes', 'required', 'integer', 'exists:categories,id'],
            'supplier_id' => ['sometimes', 'nullable', 'integer', 'exists:suppliers,id'],
            // Stok hanya berubah lewat transaksi material masuk/keluar.
            'stok' => ['prohibited'],
            'satuan' => ['sometimes', 'required', 'string', 'max:30'],
            'deskripsi' => ['sometimes', 'nullable', 'string'],
        ], ['stok.prohibited' => 'Stok hanya bisa diubah lewat transaksi material masuk atau keluar.']);

        $material->update($data);

        return response()->json([
            'message' => 'Material berhasil diperbarui.',
            'data' => $material->fresh()->load(['kategori:id,nama_kategori', 'supplier:id,nama_supplier']),
        ]);
    }

    public function destroy(Material $material): JsonResponse
    {
        if (MaterialMasuk::where('material_id', $material->id)->exists()
            || MaterialKeluar::where('material_id', $material->id)->exists()) {
            return response()->json(['message' => 'Material sudah memiliki transaksi, tidak dapat dihapus.'], 422);
        }

        $material->delete();

        return response()->json(['message' => 'Material berhasil dihapus.']);
    }
}
