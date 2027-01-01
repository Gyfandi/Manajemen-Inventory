<?php

namespace Tests\Feature\Api;

use App\Models\Secretary;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class AuthApiTest extends TestCase
{
    use RefreshDatabase;

    private function login(User $user, string $password = 'password')
    {
        return $this->postJson('/api/login', ['username' => $user->username, 'password' => $password]);
    }

    public function test_login_me_logout(): void
    {
        $user = User::factory()->create(['role' => 'admin']);
        $token = $this->login($user)->assertOk()->json('token');

        $this->withToken($token)->getJson('/api/me')->assertOk()->assertJsonPath('role', 'admin');
        $this->withToken($token)->postJson('/api/logout')->assertOk();

        $this->app['auth']->forgetGuards();
        $this->withToken($token)->getJson('/api/me')->assertUnauthorized();
    }

    public function test_wrong_password_and_guest_are_rejected(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $this->login($user, 'salah')->assertUnprocessable();
        $this->getJson('/api/me')->assertUnauthorized();
    }

    public function test_role_middleware(): void
    {
        Route::middleware(['api', 'auth:sanctum', 'aktif', 'role:admin'])->get('/api/cek-admin', fn () => 'ok');
        $token = User::factory()->create(['role' => 'sekretaris'])->createToken('t')->plainTextToken;

        $this->withToken($token)->getJson('/api/cek-admin')->assertForbidden();
    }

    public function test_inactive_secretary_is_rejected(): void
    {
        $user = User::factory()->create(['role' => 'sekretaris']);
        $token = $user->createToken('t')->plainTextToken;
        Secretary::create([
            'user_id' => $user->id, 'nama' => $user->name, 'username' => $user->username,
            'email' => $user->email, 'password' => 'x', 'status' => 'nonaktif',
        ]);

        $this->login($user)->assertForbidden();
        $this->withToken($token)->getJson('/api/me')->assertForbidden();
    }

    public function test_dashboard_web_hanya_untuk_role_pemiliknya(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'sekretaris']));

        $this->get('/admin/dashboard')->assertForbidden();
        $this->get('/owner/dashboard')->assertForbidden();
    }
}
