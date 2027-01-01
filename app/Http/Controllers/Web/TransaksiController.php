<?php

namespace App\Http\Controllers\Web;

use Illuminate\Http\Request;

abstract class TransaksiController extends CrudController
{
    protected array $relasi = ['material'];

    public function update(Request $request, int $id)
    {
        return $this->selesai(app($this->api)->update($request, $id));
    }

    public function destroy(int $id)
    {
        return $this->selesai(app($this->api)->destroy($id));
    }

    protected function cari($query, string $kata): void
    {
        $query->whereHas('material', fn ($q) => $q
            ->where('kode_material', 'like', $kata)
            ->orWhere('nama_material', 'like', $kata));
    }

    protected function kolom(): array
    {
        return [
            'Tanggal' => 'tanggal',
            'Material' => 'material.nama_material',
            'Jumlah' => 'jumlah',
            'Harga Satuan' => 'harga_satuan',
            'Total' => 'total_harga',
            'Keterangan' => 'keterangan',
        ];
    }

    protected function fields(): array
    {
        $keluar = $this->route === 'web.material-keluar';

        return [
            'material_id' => ['Material', 'select', true, $this->opsiMaterial()],
            'tanggal' => ['Tanggal', 'date', true],
            'jumlah' => ['Jumlah', 'number', true],
            'harga_satuan' => [$keluar ? 'Harga Satuan (kosong = harga masuk terakhir)' : 'Harga Satuan', 'number', ! $keluar],
            'keterangan' => ['Keterangan', 'textarea', false],
        ];
    }
}
