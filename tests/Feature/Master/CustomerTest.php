<?php

namespace Tests\Feature\Master;

use App\Models\Customer;
use App\Models\User;

class CustomerTest extends MasterTestCase
{
    private function payload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Siti', 'email' => 'siti@gmail.com', 'phone' => '081', 'role' => 'Eceran',
            'alamat' => 'Jl. A', 'kota' => 'Bandung', 'provinsi' => 'Jawa Barat',
        ], $overrides);
    }

    public function test_index_paginates_and_searches(): void
    {
        $this->getJson('/api/v1/customer')->assertOk()->assertJsonCount(3, 'data');
        $this->getJson('/api/v1/customer?search=Abid')->assertJsonCount(1, 'data');
    }

    public function test_store_validates_and_works_without_a_photo(): void
    {
        $this->postJson('/api/v1/customer', $this->payload(['role' => 'VIP', 'name' => '']))
            ->assertUnprocessable()->assertJsonValidationErrors(['role', 'name']);

        $this->postJson('/api/v1/customer', $this->payload())->assertCreated();
        $this->assertDatabaseHas('customers', ['name' => 'Siti', 'image_name' => null]);
    }

    public function test_show_update_and_delete_touch_the_customer_not_a_user(): void
    {
        $id = Customer::where('name', 'Abid Fakhri')->value('id');
        $users = User::count();

        $this->getJson("/api/v1/customer/{$id}")->assertOk()->assertJsonPath('name', 'Abid Fakhri');
        $this->postJson("/api/v1/customer/{$id}", $this->payload(['name' => 'Abid Baru']))->assertOk();
        $this->assertDatabaseHas('customers', ['id' => $id, 'name' => 'Abid Baru']);

        $this->deleteJson("/api/v1/customer/{$id}")->assertOk();
        $this->assertSoftDeleted('customers', ['id' => $id]);
        $this->assertSame($users, User::count());
    }

    public function test_the_walk_in_customer_cannot_be_deleted(): void
    {
        $this->deleteJson('/api/v1/customer/'.Customer::WALK_IN_ID)->assertUnprocessable();
        $this->assertNotSoftDeleted('customers', ['id' => Customer::WALK_IN_ID]);
    }
}
