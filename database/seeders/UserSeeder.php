<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::whereIn('email', ['admin@ameda.com', 'kasir@ameda.com', 'kasir2@ameda.com'])->delete();

        User::create([
            'name' => 'Admin Ameda',
            'email' => 'admin@ameda.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Kasir Ameda',
            'email' => 'kasir@ameda.com',
            'password' => Hash::make('password'),
            'role' => 'kasir',
        ]);

        User::create([
            'name' => 'Kasir 2',
            'email' => 'kasir2@ameda.com',
            'password' => Hash::make('password'),
            'role' => 'kasir',
        ]);
    }
}
