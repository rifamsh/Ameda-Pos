<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Buat User Admin
        \App\Models\User::create([
            'name' => 'Admin Ameda',
            'email' => 'admin@ameda.com',
            'password' => bcrypt('password123'),
            // 'role' => 'admin', // sesuaikan jika Anda sudah menambah kolom role
        ]);

        // Buat Kategori Contoh
        $category = \App\Models\Category::create(['name' => 'Makanan']);

        // Buat Produk Contoh
        \App\Models\Product::create([
            'category_id' => $category->id,
            'name' => 'Indomie Goreng',
            'barcode' => '12345678',
            'stock' => 50,
            'price_retail' => 3500,
            'price_wholesale' => 3200,
        ]);
    }
}
