<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Material;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;

class ContohDataSeeder extends Seeder
{
    public function run(): void
    {
        $sekretaris = User::where('username', 'sekretaris')->value('id');
        $supplier = Supplier::create([
            'nama_supplier' => 'PT Baja Jaya', 'telepon' => '081234567890',
            'email' => 'baja@example.com', 'kontak_person' => 'Budi', 'alamat' => 'Malang',
        ]);

        // kode, nama, kategori, satuan, jumlah masuk, jumlah keluar, harga
        $contoh = [
            ['BS-001', 'Besi Siku 4x4', 'Besi', 'Batang', 100, 15, 15000],
            ['BH-001', 'Besi Hollow 4x4', 'Besi', 'Batang', 50, 10, 45000],
            ['PL-001', 'Plat Besi 2mm', 'Plat', 'Lembar', 20, 0, 250000],
            ['KL-001', 'Kawat Las 2.6mm', 'Perlengkapan Las', 'Dus', 8, 5, 90000],
        ];

        foreach ($contoh as [$kode, $nama, $kategori, $satuan, $masuk, $keluar, $harga]) {
            $material = Material::create([
                'kode_material' => $kode,
                'nama_material' => $nama,
                'kategori_id' => Category::firstOrCreate(['nama_kategori' => $kategori])->id,
                'supplier_id' => $supplier->id,
                'satuan' => $satuan,
                'stok' => $masuk - $keluar,
            ]);

            $transaksi = fn (int $jumlah) => [
                'user_id' => $sekretaris, 'tanggal' => now()->toDateString(),
                'jumlah' => $jumlah, 'harga_satuan' => $harga, 'total_harga' => $jumlah * $harga,
            ];
            $material->materialMasuk()->create($transaksi($masuk));

            if ($keluar > 0) {
                $material->materialKeluar()->create($transaksi($keluar));
            }
        }
    }
}
