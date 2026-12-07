<?php

namespace Tests\Feature\Master;

use App\Models\Category;
use App\Models\User;

class CategoryTest extends MasterTestCase
{
    public function test_kasir_cannot_use_the_category_api(): void
    {
        $this->actingAs(User::where('username', 'kasir')->first(), 'sanctum');

        $this->getJson('/api/v1/category')->assertForbidden();
    }

    public function test_index_paginates_and_searches_by_name(): void
    {
        foreach (range(1, 12) as $i) {
            Category::create(['name' => "Bulk {$i}", 'slug' => "bulk-{$i}", 'description' => 'x', 'image_name' => 'a.jpg']);
        }

        $this->getJson('/api/v1/category')->assertOk()->assertJsonCount(10, 'data')->assertJsonPath('per_page', 10);
        $this->getJson('/api/v1/category?search=Bulk 12')->assertOk()->assertJsonCount(1, 'data');
    }

    public function test_per_page_falls_back_to_10_and_stops_at_100(): void
    {
        $this->getJson('/api/v1/category?per_page=-1')->assertOk()->assertJsonPath('per_page', 10);
        $this->getJson('/api/v1/category?per_page=0')->assertOk()->assertJsonPath('per_page', 10);
        $this->getJson('/api/v1/category?per_page=500')->assertOk()->assertJsonPath('per_page', 100);
    }

    public function test_store_requires_a_photo(): void
    {
        $this->postJson('/api/v1/category', ['name' => 'Baju', 'description' => 'Pakaian'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('photo');
    }

    public function test_store_saves_category_with_a_unique_image_name(): void
    {
        $first = $this->post('/api/v1/category', ['name' => 'Baju', 'description' => 'Pakaian', 'photo' => $this->photo('same.png')], ['Accept' => 'application/json'])
            ->assertCreated()->json();
        $second = $this->post('/api/v1/category', ['name' => 'Celana', 'description' => 'Pakaian', 'photo' => $this->photo('same.png')], ['Accept' => 'application/json'])
            ->assertCreated()->json();
        $this->track('categories', $first['image_name']);
        $this->track('categories', $second['image_name']);

        $this->assertNotSame($first['image_name'], $second['image_name']);
        $this->assertSame('baju', $first['slug']);
        $this->assertFileExists(public_path("images/categories/{$first['image_name']}"));
    }

    public function test_show_returns_the_category(): void
    {
        $this->getJson('/api/v1/category/1')->assertOk()->assertJsonPath('id', 1);
    }

    public function test_update_without_a_new_photo_keeps_the_old_one(): void
    {
        $old = Category::find(1)->image_name;

        $this->postJson('/api/v1/category/1', ['name' => 'Renamed', 'description' => 'New'])->assertOk();

        $category = Category::find(1);
        $this->assertSame('Renamed', $category->name);
        $this->assertSame('renamed', $category->slug);
        $this->assertSame($old, $category->image_name);
    }

    public function test_destroy_soft_deletes_the_category(): void
    {
        $this->deleteJson('/api/v1/category/1')->assertOk();

        $this->assertSoftDeleted('categories', ['id' => 1]);
        $this->getJson('/api/v1/category/1')->assertNotFound();
    }
}
