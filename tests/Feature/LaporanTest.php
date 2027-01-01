<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Material;
use App\Models\MaterialMasuk;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LaporanTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_dan_laporan_bisa_dibuka_oleh_semua_role_terkait(): void
    {
        $this->withoutVite();
        foreach (['admin', 'sekretaris', 'owner'] as $role) {
            $this->actingAs(User::factory()->create(['role' => $role]));
            $this->get("/{$role}/dashboard")->assertOk();
            $this->get('/laporan')->assertStatus($role === 'admin' ? 403 : 200);
        }
    }

    public function test_filter_laporan_dan_export_csv_memakai_transaksi_yang_sesuai(): void
    {
        $this->withoutVite();
        $user = User::factory()->create(['role' => 'sekretaris']);
        $material = Material::create([
            'kode_material' => 'BESI-01',
            'nama_material' => 'Besi Siku',
            'kategori_id' => Category::create(['nama_kategori' => 'Besi'])->id,
            'satuan' => 'batang',
        ]);
        MaterialMasuk::create([
            'material_id' => $material->id,
            'user_id' => $user->id,
            'tanggal' => '2027-01-01',
            'jumlah' => 10,
            'harga_satuan' => 5000,
            'total_harga' => 50000,
        ]);

        $this->actingAs($user)->get('/laporan?mulai=2027-01-01&sampai=2027-01-31&jenis=masuk')
            ->assertOk()->assertSee('Besi Siku')->assertSee('Rp 50.000');
        $response = $this->get('/laporan/export?mulai=2027-01-01&sampai=2027-01-31&jenis=masuk')->assertOk();
        $this->assertStringContainsString('text/csv', $response->headers->get('content-type'));
        $this->assertStringContainsString('Besi Siku', $response->streamedContent());
    }

    public function test_filter_tanggal_tidak_valid_ditolak(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'owner']))
            ->get('/laporan?mulai=2027-02-01&sampai=2027-01-01')
            ->assertSessionHasErrors('sampai');
    }
}
