<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/** Demo accounts. Both use the password "password". */
class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'username' => 'admin',
            'email' => 'admin@gmail.com',
            'password' => 'password',
            'phone' => '512412',
            'address' => 'Jl. SMEA 6, Jakarta Timur',
            'level' => User::LEVEL_ADMIN,
            'image_name' => '1__-vJQqeCmpw-kghDFX8yJw.png',
        ]);

        User::create([
            'name' => 'Kasir',
            'username' => 'kasir',
            'email' => 'kasir@gmail.com',
            'password' => 'password',
            'phone' => '07123123',
            'address' => 'Jl. SMEA 6, Jakarta Timur',
            'level' => User::LEVEL_KASIR,
            'image_name' => 'WhatsApp Image 2019-02-03 at 4.33.27 PM.jpeg',
        ]);
    }
}
