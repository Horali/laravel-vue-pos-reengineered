<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_spa_page_loads_for_any_path(): void
    {
        $this->withoutVite();

        $this->get('/admin/product')->assertOk()->assertSee('id="app"', false);
    }

    public function test_user_can_log_in_with_username(): void
    {
        $user = User::factory()->create(['username' => 'kasir1', 'password' => 'secret123']);

        $response = $this->postJson('/api/v1/auth/login', ['username' => 'kasir1', 'password' => 'secret123']);

        $response->assertOk()->assertJsonStructure(['access_token', 'token_type', 'user' => ['id', 'level']]);
        $this->getJson('/api/v1/auth/user', ['Authorization' => 'Bearer '.$response->json('access_token')])
            ->assertOk()
            ->assertJsonPath('data.id', $user->id);
    }

    public function test_wrong_password_is_rejected(): void
    {
        User::factory()->create(['username' => 'kasir1', 'password' => 'secret123']);

        $this->postJson('/api/v1/auth/login', ['username' => 'kasir1', 'password' => 'wrong'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('username');
    }

    public function test_logout_revokes_the_token(): void
    {
        User::factory()->create(['username' => 'kasir1', 'password' => 'secret123']);
        $token = $this->postJson('/api/v1/auth/login', ['username' => 'kasir1', 'password' => 'secret123'])->json('access_token');

        $this->postJson('/api/v1/auth/logout', [], ['Authorization' => "Bearer {$token}"])->assertOk();

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_an_expired_token_is_rejected(): void
    {
        User::factory()->create(['username' => 'kasir1', 'password' => 'secret123']);
        $token = $this->postJson('/api/v1/auth/login', ['username' => 'kasir1', 'password' => 'secret123'])->json('access_token');

        $this->travel(config('sanctum.expiration') + 1)->minutes();

        $this->getJson('/api/v1/auth/user', ['Authorization' => "Bearer {$token}"])->assertUnauthorized();
    }

    public function test_login_deletes_the_expired_tokens_of_the_user(): void
    {
        $user = User::factory()->create(['username' => 'kasir1', 'password' => 'secret123']);
        $other = User::factory()->create();
        $user->createToken('old');
        $other->createToken('old');

        $this->travel(config('sanctum.expiration') + 1)->minutes();
        $user->createToken('recent');
        $this->postJson('/api/v1/auth/login', ['username' => 'kasir1', 'password' => 'secret123'])->assertOk();

        $this->assertSame(['recent', 'pos'], $user->tokens()->orderBy('id')->pluck('name')->all());
        $this->assertSame(1, $other->tokens()->count());
    }

    public function test_level_middleware_blocks_kasir_from_admin_routes(): void
    {
        Route::middleware(['api', 'auth:sanctum', 'level:Admin'])->get('/api/test-admin-only', fn () => 'ok');

        $kasir = User::factory()->create(['level' => User::LEVEL_KASIR]);
        $admin = User::factory()->create(['level' => User::LEVEL_ADMIN]);

        $this->actingAs($kasir, 'sanctum')->getJson('/api/test-admin-only')->assertForbidden();
        $this->actingAs($admin, 'sanctum')->getJson('/api/test-admin-only')->assertOk();
    }

    public function test_guest_cannot_call_the_api(): void
    {
        $this->getJson('/api/v1/auth/user')->assertUnauthorized();
    }
}
