<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // [category_id, name, code, price, ppn %, stock, image, discount %]
        $products = [
            [1, 'Chocolatos', 'CHO1', 500, 20, 155, '23a5ae9957741bb83da2e4201c8b44ce.jpeg', 20],
            [1, 'TestPPN', 'TestPPN', 100000, 5, 20, 'Tabel Priodik HD.jpg', 5],
            [1, 'Nina Ricci', 'NIN1', 25000, 10, 40, 'TIK-produk nina ricci A2.jpg', null],
            [2, 'Tabel Periodik', 'TAB1', 15000, 10, 30, 'Tabel Priodik HD.jpg', null],
        ];

        foreach ($products as [$categoryId, $name, $code, $price, $ppn, $stock, $image, $discount]) {
            $product = Product::create([
                'category_id' => $categoryId,
                'name' => $name,
                'slug' => Str::slug($name),
                'code' => $code,
                'description' => "{$name} adalah produk contoh.",
                'price' => $price,
                'ppn' => $ppn,
                'stock' => $stock,
                'image_name' => $image,
            ]);

            if ($discount !== null) {
                $product->discount()->create(['amount' => $discount, 'status' => true]);
            }
        }
    }
}
