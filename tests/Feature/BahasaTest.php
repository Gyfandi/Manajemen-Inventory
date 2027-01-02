<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BahasaTest extends TestCase
{
    use RefreshDatabase;

    public function test_pesan_validasi_berbahasa_indonesia(): void
    {
        app()->setLocale('id');

        $this->actingAs(User::factory()->create(['role' => 'admin']), 'sanctum')
            ->postJson('/api/categories', [])
            ->assertJsonPath('errors.nama_kategori.0', 'Nama kategori wajib diisi.');
    }
}
