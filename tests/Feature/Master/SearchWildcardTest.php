<?php

namespace Tests\Feature\Master;

use App\Models\Category;

/** In every search box, % and _ are plain characters, not SQL wildcards. */
class SearchWildcardTest extends MasterTestCase
{
    public function test_percent_and_underscore_match_nothing_when_no_name_contains_them(): void
    {
        $this->getJson('/api/v1/product/search?search=%25')->assertOk()->assertJsonCount(0);
        $this->getJson('/api/v1/product/search?search=_')->assertOk()->assertJsonCount(0);
        $this->getJson('/api/v1/product?search=%25')->assertJsonPath('total', 0);
        $this->getJson('/api/v1/category?search=_')->assertJsonPath('total', 0);
        $this->getJson('/api/v1/customer?search=%25')->assertJsonPath('total', 0);
        $this->getJson('/api/v1/user?search=_')->assertJsonPath('total', 0);
    }

    public function test_percent_underscore_and_exclamation_match_themselves(): void
    {
        $this->category('Diskon 50%');
        $this->category('Snack_box');
        $this->category('Promo!');

        $this->getJson('/api/v1/category?search=50%25')->assertJsonPath('total', 1)->assertJsonPath('data.0.name', 'Diskon 50%');
        $this->getJson('/api/v1/category?search=k_b')->assertJsonPath('total', 1)->assertJsonPath('data.0.name', 'Snack_box');
        $this->getJson('/api/v1/category?search=o!')->assertJsonPath('total', 1)->assertJsonPath('data.0.name', 'Promo!');
    }

    public function test_an_empty_search_still_lists_everything(): void
    {
        $this->getJson('/api/v1/category')->assertJsonPath('total', Category::count());
    }

    private function category(string $name): void
    {
        Category::create(['name' => $name, 'slug' => str($name)->slug(), 'description' => '-', 'image_name' => 'none.png']);
    }
}
