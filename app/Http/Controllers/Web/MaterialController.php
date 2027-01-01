<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Api\MaterialController as Api;
use App\Models\Material;
use Illuminate\Http\Request;

class MaterialController extends CrudController
{
    protected string $api = Api::class;
    protected string $model = Material::class;
    protected string $route = 'web.material';
    protected string $judul = 'Material';
    protected array $relasi = ['kategori', 'supplier'];

    public function update(Request $request, Material $material)
    {
        return $this->selesai(app($this->api)->update($request, $material));
    }

    public function destroy(Material $material)
    {
        return $this->selesai(app($this->api)->destroy($material));
    }

    protected function cari($query, string $kata): void
    {
        $query->where(fn ($q) => $q->where('kode_material', 'like', $kata)->orWhere('nama_material', 'like', $kata));
    }

    protected function kolom(): array
    {
        return [
            'Kode' => 'kode_material',
            'Nama' => 'nama_material',
            'Kategori' => 'kategori.nama_kategori',
            'Supplier' => 'supplier.nama_supplier',
            'Stok' => 'stok',
            'Satuan' => 'satuan',
        ];
    }

    protected function fields(): array
    {
        return [
            'kode_material' => ['Kode Material', 'text', true],
            'nama_material' => ['Nama Material', 'text', true],
            'kategori_id' => ['Kategori', 'select', true, $this->opsiKategori()],
            'supplier_id' => ['Supplier', 'select', false, $this->opsiSupplier()],
            'satuan' => ['Satuan', 'text', true],
            'deskripsi' => ['Deskripsi', 'textarea', false],
        ];
    }
}
