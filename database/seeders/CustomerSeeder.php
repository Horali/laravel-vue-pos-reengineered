<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        $customers = [
            ['Walk-in Customer', 'cust@gmail.com', 'Walk-in', 'LOGO TECHNOBRAIN FIX.png'],
            ['Abdurrahman', 'abdurrahman@gmail.com', 'Walk-in', 'WhatsApp Image 2019-02-03 at 4.33.26 PM.jpeg'],
            ['Abid Fakhri', 'abidfakhri007@gmail.com', 'Retail', 'WhatsApp Image 2019-08-18 at 18.51.37 (1).jpeg'],
        ];

        foreach ($customers as [$name, $email, $role, $image]) {
            Customer::create([
                'name' => $name,
                'email' => $email,
                'phone' => '0813213215',
                'role' => $role,
                'alamat' => 'Jl. SMEA 6',
                'kota' => 'Jakarta Timur',
                'provinsi' => 'DKI Jakarta',
                'image_name' => $image,
            ]);
        }
    }
}
