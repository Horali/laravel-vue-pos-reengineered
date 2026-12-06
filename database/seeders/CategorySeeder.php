<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['Makanan Ringan', 'Snack dan makanan ringan', '6446d4c4-852e-42ec-b814-bcaaa1d0c5b0.jpeg'],
            ['Alat Tulis', 'Buku, pena dan alat tulis', '8811742_8a803514-bb65-4375-b71c-f5edfaf86a9d_1680_1798.png'],
        ];

        foreach ($categories as [$name, $description, $image]) {
            Category::create([
                'name' => $name,
                'slug' => Str::slug($name),
                'description' => $description,
                'image_name' => $image,
            ]);
        }
    }
}
