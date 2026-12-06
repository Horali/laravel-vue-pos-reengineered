<?php

namespace Database\Seeders;

use App\Models\PaymentMethod;
use Illuminate\Database\Seeder;

class PaymentMethodSeeder extends Seeder
{
    public function run(): void
    {
        PaymentMethod::create(['name' => 'Uang Cash', 'description' => 'Uang Cash', 'is_active' => true]);
    }
}
