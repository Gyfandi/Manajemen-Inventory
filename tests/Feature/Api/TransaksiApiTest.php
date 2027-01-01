<?php

namespace Tests\Feature\Api;

use App\Models\Category;
use App\Models\Material;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class TransaksiApiTest extends TestCase
{
    use RefreshDatabase;

    private function material(string $kode = 'BS-01'): Material
    {
        $kategori = Category::firstOrCreate(['nama_kategori' => 'Besi']);

        return Material::create([
            'kode_material' => $kode,
            'nama_material' => "Besi {$kode}",
            'kategori_id' => $kategori->id,
            'satuan' => 'batang',
        ]);
    }

    private function login(string $role = 'sekretaris'): void
    {
        Sanctum::actingAs(User::factory()->create(['role' => $role]));
    }

    private function masuk(Material $material, int $jumlah = 10)
    {
        return $this->postJson('/api/material-masuk', [
            'material_id' => $material->id,
            'tanggal' => '2027-01-01',
            'jumlah' => $jumlah,
            'harga_satuan' => 50000,
        ]);
    }

    public function test_stok_dan_total_harga_dihitung_otomatis(): void
    {
        $this->login('sekretaris');
        $material = $this->material();

        $this->masuk($material)->assertCreated()->assertJsonPath('data.total_harga', 500000);

        $this->postJson('/api/material-keluar', [
            'material_id' => $material->id,
            'tanggal' => '2027-01-01',
            'jumlah' => 4,
        ])->assertCreated()->assertJsonPath('data.total_harga', 200000);

        $this->assertSame(6, $material->fresh()->stok);
    }

    public function test_keluar_melebihi_stok_ditolak(): void
    {
        $this->login();
        $material = $this->material();
        $this->masuk($material, 2);

        $this->postJson('/api/material-keluar', [
            'material_id' => $material->id,
            'tanggal' => '2027-01-01',
            'jumlah' => 3,
        ])->assertUnprocessable()->assertJsonValidationErrors('jumlah');

        $this->assertSame(2, $material->fresh()->stok);
        $this->assertDatabaseCount('material_keluar', 0);
    }

    public function test_ubah_dan_hapus_menyesuaikan_stok(): void
    {
        $this->login();
        $material = $this->material();
        $lain = $this->material('BS-02');
        $id = $this->masuk($material)->json('data.id');

        $this->patchJson("/api/material-masuk/{$id}", ['jumlah' => 7])->assertOk();
        $this->assertSame(7, $material->fresh()->stok);

        $this->patchJson("/api/material-masuk/{$id}", ['material_id' => $lain->id])->assertOk();
        $this->assertSame(0, $material->fresh()->stok);
        $this->assertSame(7, $lain->fresh()->stok);

        $this->deleteJson("/api/material-masuk/{$id}")->assertOk();
        $this->assertSame(0, $lain->fresh()->stok);
    }

    public function test_masuk_yang_sudah_terpakai_tidak_bisa_dihapus(): void
    {
        $this->login();
        $material = $this->material();
        $id = $this->masuk($material)->json('data.id');
        $this->postJson('/api/material-keluar', [
            'material_id' => $material->id,
            'tanggal' => '2027-01-01',
            'jumlah' => 5,
        ]);

        $this->deleteJson("/api/material-masuk/{$id}")->assertUnprocessable();
        $this->assertSame(5, $material->fresh()->stok);
        $this->login('admin');
        $this->deleteJson("/api/materials/{$material->id}")->assertUnprocessable();
    }

    public function test_owner_tidak_boleh_mengakses(): void
    {
        $this->login('owner');

        $this->getJson('/api/material-masuk')->assertForbidden();
    }

    public function test_admin_tidak_boleh_mengakses(): void
    {
        $this->login('admin');

        $this->getJson('/api/material-masuk')->assertForbidden();
        $this->getJson('/api/material-keluar')->assertForbidden();
    }

    public function test_ubah_keluar_menghitung_ulang_harga(): void
    {
        $this->login();
        $besi = $this->material('BESI');
        $semen = $this->material('SEMEN');
        foreach ([[$besi, 5000], [$semen, 900]] as [$material, $harga]) {
            $this->postJson('/api/material-masuk', [
                'material_id' => $material->id, 'tanggal' => '2027-01-01', 'jumlah' => 10, 'harga_satuan' => $harga,
            ])->assertCreated();
        }

        $id = $this->postJson('/api/material-keluar', [
            'material_id' => $besi->id, 'tanggal' => '2027-01-02', 'jumlah' => 2,
        ])->assertCreated()->json('data.id');
        $url = "/api/material-keluar/{$id}";

        // Harga dikosongkan.
        $this->assertEquals(10000, $this->patchJson($url, ['harga_satuan' => null])->assertOk()->json('data.total_harga'));

        // Ganti material, form masih membawa harga lama.
        $data = $this->patchJson($url, ['material_id' => $semen->id, 'harga_satuan' => '5000.00'])->assertOk()->json('data');
        $this->assertEquals([900, 1800], [$data['harga_satuan'], $data['total_harga']]);

        // Harga yang diketik sendiri tetap dipakai.
        $data = $this->patchJson($url, ['material_id' => $besi->id, 'harga_satuan' => 6000])->assertOk()->json('data');
        $this->assertEquals(12000, $data['total_harga']);
    }
}
