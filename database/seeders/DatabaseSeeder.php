<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            PaymentMethodSeeder::class,
            CustomerSeeder::class,
            CategorySeeder::class,
            ProductSeeder::class,
        ]);

        // Sample sales for the dashboard. Tests start without orders.
        if (! app()->runningUnitTests()) {
            $this->call(OrderSeeder::class);
        }
    }
}
