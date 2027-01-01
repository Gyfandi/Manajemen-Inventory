<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Material;
use App\Models\MaterialMasuk;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FrontendTest extends TestCase
{
    use RefreshDatabase;

    public function test_alur_kategori_material_dan_transaksi(): void
    {
        $this->withoutVite();
        $this->actingAs(User::factory()->create(['role' => 'admin']));

        $this->post('/kategori', ['nama_kategori' => 'Besi'])->assertRedirect('/kategori');
        $kategori = Category::firstOrFail();

        $this->post('/material', ['kode_material' => 'B01', 'nama_material' => 'Besi Siku', 'kategori_id' => $kategori->id, 'satuan' => 'batang'])->assertRedirect('/material');
        $material = Material::firstOrFail();

        $this->actingAs(User::factory()->create(['role' => 'sekretaris']));
        $data = ['material_id' => $material->id, 'tanggal' => '2027-01-01'];
        $this->post('/material-masuk', $data + ['jumlah' => 10, 'harga_satuan' => 5000])->assertRedirect('/material-masuk');
        $this->post('/material-keluar', $data + ['jumlah' => 4, 'harga_satuan' => ''])->assertRedirect('/material-keluar');
        $this->assertEquals(6, $material->fresh()->stok);

        $this->post('/material-keluar', $data + ['jumlah' => 99])->assertSessionHasErrors('jumlah');

        $masuk = MaterialMasuk::firstOrFail();
        $this->put("/material-masuk/{$masuk->id}", $data + ['jumlah' => 12, 'harga_satuan' => 5000])->assertRedirect();
        $this->assertEquals(8, $material->fresh()->stok);

        foreach (['material-masuk', 'material-keluar'] as $halaman) {
            $this->get("/$halaman")->assertOk();
            $this->get("/$halaman/create")->assertOk();
        }
        $this->get("/material-masuk/{$masuk->id}/edit")->assertOk();

        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $this->delete("/kategori/{$kategori->id}")->assertSessionHas('error');
        foreach (['kategori', 'material'] as $halaman) {
            $this->get("/$halaman")->assertOk();
            $this->get("/$halaman/create")->assertOk();
        }
        $this->get("/material/{$material->id}/edit")->assertOk();
        $this->get("/kategori/{$kategori->id}/edit")->assertOk();
        $this->get('/material-masuk')->assertForbidden();
        $this->get('/material-keluar')->assertForbidden();
    }

    public function test_sekretaris_tidak_bisa_buka_master_data(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'sekretaris']));

        $this->get('/material')->assertForbidden();
        $this->get('/material-masuk')->assertOk();
    }
}
