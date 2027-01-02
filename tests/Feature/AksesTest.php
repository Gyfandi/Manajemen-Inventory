<?php

namespace Tests\Feature;

use App\Models\Owner;
use App\Models\Secretary;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AksesTest extends TestCase
{
    use RefreshDatabase;

    private function akun(string $role): User
    {
        $user = User::factory()->create(['role' => $role]);
        $user->sinkronProfil();

        return $user;
    }

    public function test_register_publik_tidak_tersedia(): void
    {
        $this->get('/register')->assertNotFound();
        $this->post('/register')->assertNotFound();
    }

    public function test_owner_nonaktif_tidak_bisa_login_dan_sesinya_diputus(): void
    {
        $owner = $this->akun('owner');
        Owner::where('user_id', $owner->id)->update(['status' => 'nonaktif']);

        $this->post('/login', ['username' => $owner->username, 'password' => 'password'])
            ->assertSessionHasErrors('username');
        $this->assertGuest();

        $this->actingAs($owner)->get('/owner/dashboard')->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_owner_tidak_bisa_mengubah_status_sendiri(): void
    {
        $user = $this->akun('owner');
        $owner = Owner::where('user_id', $user->id)->first();

        $this->actingAs($user)->put(route('owner.update', $owner), [
            'nama' => 'Baru', 'username' => $user->username, 'email' => $user->email,
            'no_telp' => '0812', 'status' => 'nonaktif',
        ])->assertSessionHasNoErrors();

        $this->assertSame('aktif', $owner->fresh()->status);
    }

    public function test_menu_users_membuat_dan_memindahkan_profil(): void
    {
        $admin = $this->akun('admin');
        $data = ['name' => 'Sari', 'username' => 'sari', 'email' => 'sari@x.com', 'role' => 'sekretaris'];

        $this->actingAs($admin)->post('/admin/users', $data + ['password' => 'password']);
        $user = User::where('username', 'sari')->firstOrFail();
        $this->assertTrue(Secretary::where('user_id', $user->id)->exists());

        $this->put("/admin/users/{$user->id}", ['role' => 'owner'] + $data);
        $this->assertFalse(Secretary::where('user_id', $user->id)->exists());
        $this->assertTrue(Owner::where('user_id', $user->id)->exists());
    }

    public function test_owner_aktif_terakhir_tidak_bisa_dihapus_atau_dipindah(): void
    {
        $admin = $this->akun('admin');
        $owner = $this->akun('owner');

        $this->actingAs($admin)->delete("/admin/users/{$owner->id}")->assertSessionHas('error');
        $this->put("/admin/users/{$owner->id}", [
            'name' => 'X', 'username' => $owner->username, 'email' => $owner->email, 'role' => 'sekretaris',
        ])->assertSessionHasErrors('role');
        $this->assertSame('owner', $owner->fresh()->role);
    }

    public function test_ubah_profil_ikut_ke_data_sekretaris(): void
    {
        $user = $this->akun('sekretaris');

        $this->actingAs($user)->patch('/profile', ['name' => 'Nama Baru', 'email' => 'baru@x.com'])->assertSessionHasNoErrors();

        $this->assertSame('Nama Baru', Secretary::where('user_id', $user->id)->value('nama'));
    }

    public function test_jumlah_stok_menipis_dan_contoh_data(): void
    {
        $this->withoutVite();
        $this->seed();
        $kategori = \App\Models\Category::first()->id;
        foreach (range(1, 7) as $i) {
            \App\Models\Material::create(['kode_material' => "X{$i}", 'nama_material' => "X{$i}", 'kategori_id' => $kategori, 'satuan' => 'Pcs']);
        }

        // 7 material baru + Kawat Las (stok 3).
        $this->actingAs(User::where('role', 'admin')->first())->get('/admin/dashboard')->assertViewHas('jumlahMenipis', 8);
    }

    public function test_owner_aktif_terakhir_tidak_bisa_dinonaktifkan(): void
    {
        $admin = $this->akun('admin');
        $user = $this->akun('owner');
        $owner = Owner::where('user_id', $user->id)->first();

        $this->actingAs($admin)->put(route('owner.update', $owner), [
            'nama' => 'O', 'username' => $user->username, 'email' => $user->email, 'no_telp' => '1', 'status' => 'nonaktif',
        ])->assertSessionHasErrors('status');
        $this->assertSame('aktif', $owner->fresh()->status);
    }

    public function test_akun_yang_punya_transaksi_tidak_bisa_dihapus(): void
    {
        $this->seed();
        $admin = User::where('role', 'admin')->first();
        $sekretaris = User::where('role', 'sekretaris')->first();
        $sekretaris->sinkronProfil();
        $profil = Secretary::where('user_id', $sekretaris->id)->first();

        $this->actingAs($admin)->delete("/admin/secretaries/{$profil->id}")->assertSessionHas('error');
        $this->delete("/admin/users/{$sekretaris->id}")->assertSessionHas('error');
        $this->assertModelExists($sekretaris);
    }

    public function test_password_pendek_ditolak_dan_404_api_berbahasa_indonesia(): void
    {
        $admin = $this->akun('admin');

        $this->actingAs($admin)->post('/admin/users', [
            'name' => 'P', 'username' => 'pp', 'email' => 'p@x.com', 'password' => '123456', 'role' => 'sekretaris',
        ])->assertSessionHasErrors('password');

        $this->actingAs($admin, 'sanctum')->getJson('/api/materials/999999')
            ->assertNotFound()->assertExactJson(['message' => 'Data tidak ditemukan.']);
    }

    public function test_admin_tidak_bisa_menghapus_akun_sendiri(): void
    {
        $admin = $this->akun('admin');

        $this->actingAs($admin)->delete("/admin/users/{$admin->id}");

        $this->assertModelExists($admin);
    }
}
