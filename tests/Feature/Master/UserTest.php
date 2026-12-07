<?php

namespace Tests\Feature\Master;

use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserTest extends MasterTestCase
{
    private function payload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Budi', 'username' => 'budi', 'email' => 'budi@gmail.com', 'phone' => '081',
            'address' => 'Jakarta', 'level' => 'Kasir', 'password' => 'secret123',
        ], $overrides);
    }

    public function test_kasir_cannot_use_the_user_api(): void
    {
        $this->actingAs(User::where('username', 'kasir')->first(), 'sanctum');

        $this->getJson('/api/v1/user')->assertForbidden();
    }

    public function test_index_lists_and_searches_users_without_passwords(): void
    {
        $this->getJson('/api/v1/user')->assertOk()->assertJsonCount(2, 'data')->assertJsonMissingPath('data.0.password');
        $this->getJson('/api/v1/user?search=kasir')->assertJsonCount(1, 'data');
    }

    public function test_store_hashes_the_password_and_the_photo_is_optional(): void
    {
        $this->postJson('/api/v1/user', $this->payload())->assertCreated();

        $user = User::where('username', 'budi')->first();
        $this->assertTrue(Hash::check('secret123', $user->password));
        $this->assertNull($user->image_name);
    }

    public function test_store_validates_unique_username_and_level(): void
    {
        $this->postJson('/api/v1/user', $this->payload(['username' => 'admin', 'level' => 'Boss']))
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['username', 'level']);
    }

    public function test_update_may_keep_own_email_and_username_and_keeps_password_when_empty(): void
    {
        $kasir = User::where('username', 'kasir')->first();
        $oldHash = $kasir->password;

        $this->postJson("/api/v1/user/{$kasir->id}", $this->payload(['username' => 'kasir', 'email' => 'kasir@gmail.com', 'password' => '', 'name' => 'Kasir Baru']))
            ->assertOk();

        $kasir->refresh();
        $this->assertSame('Kasir Baru', $kasir->name);
        $this->assertSame($oldHash, $kasir->password);
    }

    public function test_update_hashes_a_new_password(): void
    {
        $kasir = User::where('username', 'kasir')->first();

        $this->postJson("/api/v1/user/{$kasir->id}", $this->payload(['username' => 'kasir', 'email' => 'kasir@gmail.com', 'password' => 'newpass99']))->assertOk();

        $kasir->refresh();
        $this->assertNotSame('newpass99', $kasir->password);
        $this->assertTrue(Hash::check('newpass99', $kasir->password));
    }

    public function test_update_rejects_the_username_of_another_user(): void
    {
        $kasir = User::where('username', 'kasir')->first();

        $this->postJson("/api/v1/user/{$kasir->id}", $this->payload(['username' => 'admin', 'email' => 'kasir@gmail.com']))
            ->assertUnprocessable()->assertJsonValidationErrors('username');
    }

    public function test_update_keeps_your_own_level_but_may_change_another_users_level(): void
    {
        $admin = User::where('username', 'admin')->first();
        $kasir = User::where('username', 'kasir')->first();

        $this->postJson("/api/v1/user/{$admin->id}", $this->payload(['username' => 'admin', 'email' => 'admin@gmail.com', 'level' => 'Kasir']))
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['level' => 'Anda tidak bisa mengubah level akun sendiri.']);
        $this->assertSame('Admin', $admin->refresh()->level);

        $this->postJson("/api/v1/user/{$admin->id}", $this->payload(['username' => 'admin', 'email' => 'admin@gmail.com', 'level' => 'Admin', 'name' => 'Admin Baru']))
            ->assertOk();

        $this->postJson("/api/v1/user/{$kasir->id}", $this->payload(['username' => 'kasir', 'email' => 'kasir@gmail.com', 'level' => 'Admin']))
            ->assertOk();
        $this->assertSame('Admin', $kasir->refresh()->level);
    }

    public function test_destroy_deletes_a_user_but_not_yourself(): void
    {
        $kasir = User::where('username', 'kasir')->first();
        $admin = User::where('username', 'admin')->first();
        // The delete removes the user's image file, so do not point at a seed image.
        $kasir->update(['image_name' => null]);

        $this->deleteJson("/api/v1/user/{$admin->id}")->assertUnprocessable();
        $this->deleteJson("/api/v1/user/{$kasir->id}")->assertOk();
        $this->assertDatabaseMissing('users', ['id' => $kasir->id]);
    }

    public function test_destroy_keeps_a_user_who_has_orders(): void
    {
        $kasir = User::where('username', 'kasir')->first();
        $product = Product::where('code', 'TAB1')->first();

        $this->actingAs($kasir, 'sanctum')
            ->postJson('/api/v1/transaction/new', ['cart' => [['id' => $product->id, 'quantity' => 1]], 'bayar' => 100000])
            ->assertCreated();

        $this->actingAs(User::where('username', 'admin')->first(), 'sanctum')
            ->deleteJson("/api/v1/user/{$kasir->id}")
            ->assertUnprocessable()
            ->assertJsonPath('message', 'Pengguna sudah memiliki transaksi, jadi tidak bisa dihapus.');
        $this->assertDatabaseHas('users', ['id' => $kasir->id]);
    }
}
