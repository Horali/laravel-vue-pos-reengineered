<?php

namespace Tests\Feature\Master;

use App\Models\Product;

class ProductTest extends MasterTestCase
{
    private function payload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Pensil 2B', 'code' => 'PEN1', 'category_id' => 1, 'description' => 'Pensil',
            'price' => 3000, 'ppn' => 10, 'stock' => 50,
        ], $overrides);
    }

    public function test_index_searches_by_name_or_code(): void
    {
        $this->getJson('/api/v1/product?search=Chocolatos')->assertOk()->assertJsonCount(1, 'data');
        $this->getJson('/api/v1/product?search=TAB1')->assertOk()->assertJsonCount(1, 'data');
        // A-4: name AND code would find nothing here.
        $this->getJson('/api/v1/product?search=Nina')->assertJsonPath('data.0.code', 'NIN1');
        $this->getJson('/api/v1/product')->assertJsonCount(4, 'data')->assertJsonPath('data.0.category.name', fn ($n) => is_string($n));
    }

    public function test_store_requires_photo_and_ppn(): void
    {
        $this->postJson('/api/v1/product', $this->payload(['ppn' => null]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['photo', 'ppn']);
    }

    public function test_store_rejects_a_duplicate_code(): void
    {
        $this->postJson('/api/v1/product', $this->payload(['code' => 'CHO1', 'photo' => $this->photo()]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors('code');
    }

    public function test_store_saves_slug_ppn_and_image(): void
    {
        $product = $this->post('/api/v1/product', $this->payload(['photo' => $this->photo()]), ['Accept' => 'application/json'])
            ->assertCreated()->json();
        $this->track('products', $product['image_name']);

        $this->assertDatabaseHas('products', ['code' => 'PEN1', 'slug' => 'pensil-2b', 'ppn' => 10]);
    }

    public function test_update_saves_ppn_and_slug_and_may_keep_its_own_code(): void
    {
        $id = Product::where('code', 'CHO1')->value('id');

        $this->postJson("/api/v1/product/{$id}", $this->payload(['name' => 'Choco Baru', 'code' => 'CHO1', 'ppn' => 15]))->assertOk();

        $this->assertDatabaseHas('products', ['id' => $id, 'slug' => 'choco-baru', 'ppn' => 15, 'name' => 'Choco Baru']);
    }

    public function test_show_and_soft_delete(): void
    {
        $id = Product::where('code', 'CHO1')->value('id');

        $this->getJson("/api/v1/product/{$id}")->assertOk()->assertJsonPath('code', 'CHO1');
        $this->deleteJson("/api/v1/product/{$id}")->assertOk();
        $this->assertSoftDeleted('products', ['id' => $id]);
    }
}
