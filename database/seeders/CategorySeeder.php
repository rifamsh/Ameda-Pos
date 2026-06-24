<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Makanan Ringan',
            'Minuman',
            'Sembako',
            'Rokok & Linting',
            'Alat Tulis',
            'Perawatan Diri',
            'Pembersih',
            'Minuman Kemasan',
        ];

        foreach ($categories as $name) {
            Category::create(compact('name'));
        }
    }
}
