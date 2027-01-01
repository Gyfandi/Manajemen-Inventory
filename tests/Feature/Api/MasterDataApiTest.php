<?php

namespace Tests\Feature\Api;

use App\Models\Category;
use App\Models\Material;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MasterDataApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_stok_tidak_bisa_diubah_lewat_material(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']), 'sanctum');
        $kategori = \App\Models\Category::create(['nama_kategori' => 'Besi']);

        $id = $this->postJson('/api/materials', [
            'kode_material' => 'B01', 'nama_material' => 'Besi', 'kategori_id' => $kategori->id,
            'satuan' => 'Batang', 'stok' => 5,
        ])->assertCreated()->json('data.id');

        $this->patchJson("/api/materials/{$id}", ['stok' => 99])->assertJsonValidationErrors('stok');
        $this->patchJson("/api/materials/{$id}", ['nama_material' => 'Besi Baru'])->assertOk()->assertJsonPath('data.stok', 5);
        $this->get("/material/{$id}/edit")->assertOk()->assertDontSee('name="stok"', false);
    }

    public function test_supplier_terpakai_tidak_bisa_dihapus_lewat_web(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $supplier = \App\Models\Supplier::create(['nama_supplier' => 'PT A']);
        \App\Models\Material::create([
            'kode_material' => 'B02', 'nama_material' => 'Besi', 'satuan' => 'Batang', 'supplier_id' => $supplier->id,
            'kategori_id' => \App\Models\Category::create(['nama_kategori' => 'Besi'])->id,
        ]);

        $this->delete("/admin/suppliers/{$supplier->id}")->assertSessionHas('error');
        $this->assertModelExists($supplier);

        foreach (range(1, 11) as $i) {
            \App\Models\Supplier::create(['nama_supplier' => "PT {$i}"]);
        }
        $this->get('/admin/suppliers?page=2')->assertOk();
    }

    private function adminToken(): string
    {
        return User::factory()->create(['role' => 'admin'])
            ->createToken('test')->plainTextToken;
    }

    public function test_admin_can_manage_categories(): void
    {
        $this->withToken($this->adminToken())
            ->postJson('/api/categories', ['nama_kategori' => 'Elektronik', 'deskripsi' => 'Peralatan elektronik'])
            ->assertCreated()
            ->assertJsonPath('data.nama_kategori', 'Elektronik');

        $category = Category::firstOrFail();

        $this->getJson('/api/categories?search=elektronik&per_page=5')
            ->assertOk()
            ->assertJsonPath('data.0.id', $category->id)
            ->assertJsonPath('per_page', 5);

        $this->putJson("/api/categories/{$category->id}", ['nama_kategori' => 'Elektronik Rumah'])
            ->assertOk()
            ->assertJsonPath('data.nama_kategori', 'Elektronik Rumah');

        $this->deleteJson("/api/categories/{$category->id}")->assertOk();
        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_admin_can_manage_suppliers(): void
    {
        $this->withToken($this->adminToken())
            ->postJson('/api/suppliers', [
                'nama_supplier' => 'PT Sumber Makmur',
                'email' => 'supplier@example.com',
                'telepon' => '08123456789',
            ])
            ->assertCreated()
            ->assertJsonPath('data.nama_supplier', 'PT Sumber Makmur');

        $supplier = Supplier::firstOrFail();

        $this->getJson('/api/suppliers?search=sumber')->assertOk()
            ->assertJsonPath('data.0.id', $supplier->id);

        $this->patchJson("/api/suppliers/{$supplier->id}", ['nama_supplier' => 'PT Sumber Jaya'])
            ->assertOk()
            ->assertJsonPath('data.nama_supplier', 'PT Sumber Jaya');

        $this->deleteJson("/api/suppliers/{$supplier->id}")->assertOk();
        $this->assertDatabaseMissing('suppliers', ['id' => $supplier->id]);
    }

    public function test_admin_can_manage_materials_and_see_relations(): void
    {
        $token = $this->adminToken();
        $category = Category::create(['nama_kategori' => 'Bahan Baku']);
        $supplier = Supplier::create(['nama_supplier' => 'Supplier Utama']);

        $this->withToken($token)->postJson('/api/materials', [
            'kode_material' => 'MAT-001',
            'nama_material' => 'Besi Hollow',
            'kategori_id' => $category->id,
            'supplier_id' => $supplier->id,
            'satuan' => 'batang',
        ])->assertCreated()
            ->assertJsonPath('data.kategori.nama_kategori', 'Bahan Baku')
            ->assertJsonPath('data.supplier.nama_supplier', 'Supplier Utama');

        $material = Material::firstOrFail();

        $this->getJson('/api/materials?search=Bahan%20Baku')
            ->assertOk()
            ->assertJsonPath('data.0.id', $material->id);

        $this->patchJson("/api/materials/{$material->id}", ['nama_material' => 'Besi Hollow 4x4'])
            ->assertOk()
            ->assertJsonPath('data.nama_material', 'Besi Hollow 4x4');

        $this->deleteJson("/api/materials/{$material->id}")->assertOk();
        $this->assertDatabaseMissing('materials', ['id' => $material->id]);
    }

    public function test_validation_and_foreign_key_references_are_enforced(): void
    {
        $token = $this->adminToken();

        $this->withToken($token)->postJson('/api/categories', ['nama_kategori' => ''])
            ->assertUnprocessable()->assertJsonStructure(['message', 'errors']);

        $this->withToken($token)->postJson('/api/materials', [
            'kode_material' => 'MAT-X',
            'nama_material' => 'Material X',
            'kategori_id' => 999,
            'supplier_id' => 999,
            'satuan' => 'pcs',
        ])->assertUnprocessable()->assertJsonValidationErrors(['kategori_id', 'supplier_id']);
    }

    public function test_category_and_supplier_in_use_cannot_be_deleted(): void
    {
        $token = $this->adminToken();
        $category = Category::create(['nama_kategori' => 'Kategori Aktif']);
        $supplier = Supplier::create(['nama_supplier' => 'Supplier Aktif']);
        Material::create([
            'kode_material' => 'MAT-A',
            'nama_material' => 'Material A',
            'kategori_id' => $category->id,
            'supplier_id' => $supplier->id,
            'satuan' => 'pcs',
        ]);

        $this->withToken($token)->deleteJson("/api/categories/{$category->id}")
            ->assertUnprocessable();
        $this->withToken($token)->deleteJson("/api/suppliers/{$supplier->id}")
            ->assertUnprocessable();
    }

    public function test_master_data_endpoints_require_authentication_and_admin_role(): void
    {
        $this->getJson('/api/materials')->assertUnauthorized();

        $secretaryToken = User::factory()->create(['role' => 'sekretaris'])
            ->createToken('secretary')->plainTextToken;

        $this->withToken($secretaryToken)->getJson('/api/materials')->assertForbidden();
    }
}
