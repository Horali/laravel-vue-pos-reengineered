<?php

namespace Tests\Feature\Master;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Guards the endpoints that Half B (cashier) uses from Half A. */
class CashierLookupTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->actingAs(User::where('username', 'kasir')->first(), 'sanctum');
    }

    public function test_product_search_keeps_the_frozen_json_shape(): void
    {
        $response = $this->getJson('/api/v1/product/search?search=CHO')->assertOk();

        $response->assertJsonCount(1)
            ->assertJsonStructure([['id', 'name', 'code', 'price', 'ppn', 'stock', 'image_name', 'discount' => ['id', 'amount', 'status']]])
            ->assertJsonPath('0.name', 'Chocolatos')
            ->assertJsonPath('0.discount.amount', 20);
    }

    public function test_product_search_matches_name_or_code_and_returns_null_discount(): void
    {
        $this->getJson('/api/v1/product/search?search=Nina')
            ->assertOk()
            ->assertJsonPath('0.code', 'NIN1')
            ->assertJsonPath('0.discount', null);

        $this->getJson('/api/v1/product/search?search=TAB1')->assertJsonPath('0.name', 'Tabel Periodik');
    }

    public function test_product_search_returns_at_most_five_rows(): void
    {
        $this->assertLessThanOrEqual(5, count($this->getJson('/api/v1/product/search')->json()));
    }

    public function test_customer_all_lists_customers_by_name(): void
    {
        $this->getJson('/api/v1/customer/all')
            ->assertOk()
            ->assertJsonCount(3, 'data')
            ->assertJsonPath('data.0.name', 'Abdurrahman');
    }
}
