<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FrontendTest extends TestCase
{
    use RefreshDatabase;

    private function masukSebagai(string $role): void
    {
        $this->withoutVite();
        $this->actingAs(User::factory()->create(['role' => $role]));
    }

    public function test_halaman_crud_sesuai_role(): void
    {
        $master = ['/material', '/kategori', '/admin/suppliers'];
        $transaksi = ['/material-masuk', '/material-keluar'];

        foreach (['admin' => [$master, $transaksi], 'sekretaris' => [$transaksi, $master]] as $role => [$boleh, $dilarang]) {
            $this->masukSebagai($role);
            foreach ($boleh as $url) {
                $this->get($url)->assertOk()->assertSee('x-data="crud(', false);
                $this->get("{$url}/create")->assertOk();
            }
            foreach ($dilarang as $url) {
                $this->get($url)->assertForbidden();
            }
        }
    }

    public function test_sesi_web_bisa_memakai_api(): void
    {
        $this->masukSebagai('sekretaris');

        $this->getJson('/api/material-options', ['Referer' => 'http://localhost'])->assertOk()->assertJsonStructure(['data']);
        $this->postJson('/api/logout', [], ['Referer' => 'http://localhost'])->assertOk();
    }
}
