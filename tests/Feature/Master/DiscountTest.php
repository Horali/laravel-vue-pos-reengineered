<?php

namespace Tests\Feature\Master;

use App\Models\Discount;
use App\Models\Product;

class DiscountTest extends MasterTestCase
{
    public function test_index_lists_discounts_with_their_product(): void
    {
        $this->getJson('/api/v1/discount')->assertOk()->assertJsonStructure(['data' => [['id', 'amount', 'product' => ['name', 'code']]]]);
    }

    public function test_store_picks_the_product_by_code(): void
    {
        $product = Product::where('code', 'NIN1')->first();

        $this->postJson('/api/v1/discount', ['product_code' => 'NIN1', 'amount' => 15])->assertCreated();

        $this->assertDatabaseHas('discounts', ['product_id' => $product->id, 'amount' => 15, 'status' => 1]);
    }

    public function test_store_updates_the_existing_discount_of_a_product(): void
    {
        $count = Discount::count();

        $this->postJson('/api/v1/discount', ['product_code' => 'CHO1', 'amount' => 30])->assertOk();

        $this->assertSame($count, Discount::count());
        $this->assertSame(30.0, Product::where('code', 'CHO1')->first()->discount->amount);
    }

    public function test_store_validates_code_and_amount(): void
    {
        $this->postJson('/api/v1/discount', ['product_code' => 'NOPE', 'amount' => 150])
            ->assertUnprocessable()->assertJsonValidationErrors(['product_code', 'amount']);
    }

    public function test_destroy_removes_the_discount(): void
    {
        $id = Discount::first()->id;

        $this->deleteJson("/api/v1/discount/{$id}")->assertOk();
        $this->assertDatabaseMissing('discounts', ['id' => $id]);
    }
}
