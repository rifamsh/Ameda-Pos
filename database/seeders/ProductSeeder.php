<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::pluck('id', 'name');

        $products = [
            // Makanan Ringan
            ['category' => 'Makanan Ringan', 'barcode' => '8991001001001', 'name' => 'Indomie Goreng', 'stock' => 100, 'price_retail' => 3500],
            ['category' => 'Makanan Ringan', 'barcode' => '8991001001002', 'name' => 'Indomie Kari Ayam', 'stock' => 80, 'price_retail' => 3500],
            ['category' => 'Makanan Ringan', 'barcode' => '8991001001003', 'name' => 'Chitato Sapi Panggang', 'stock' => 60, 'price_retail' => 6500],
            ['category' => 'Makanan Ringan', 'barcode' => '8991001001004', 'name' => 'Qtela', 'stock' => 50, 'price_retail' => 5000],
            ['category' => 'Makanan Ringan', 'barcode' => '8991001001005', 'name' => 'Taro Net', 'stock' => 45, 'price_retail' => 6000],
            ['category' => 'Makanan Ringan', 'barcode' => '8991001001006', 'name' => 'Pocky', 'stock' => 40, 'price_retail' => 7500],
            ['category' => 'Makanan Ringan', 'barcode' => '8991001001007', 'name' => 'Good Time', 'stock' => 55, 'price_retail' => 5500],

            // Minuman
            ['category' => 'Minuman', 'barcode' => '8991001002001', 'name' => 'Aqua 600ml', 'stock' => 150, 'price_retail' => 3000],
            ['category' => 'Minuman', 'barcode' => '8991001002002', 'name' => 'Teh Pucuk 500ml', 'stock' => 120, 'price_retail' => 3500],
            ['category' => 'Minuman', 'barcode' => '8991001002003', 'name' => 'Coca-Cola 390ml', 'stock' => 80, 'price_retail' => 5000],
            ['category' => 'Minuman', 'barcode' => '8991001002004', 'name' => 'Sprite 390ml', 'stock' => 75, 'price_retail' => 5000],
            ['category' => 'Minuman', 'barcode' => '8991001002005', 'name' => 'Pocari Sweat 500ml', 'stock' => 60, 'price_retail' => 7000],
            ['category' => 'Minuman', 'barcode' => '8991001002006', 'name' => 'Fanta 390ml', 'stock' => 70, 'price_retail' => 5000],

            // Sembako
            ['category' => 'Sembako', 'barcode' => '8991001003001', 'name' => 'Beras Rojo Lele 5kg', 'stock' => 30, 'price_retail' => 68000],
            ['category' => 'Sembako', 'barcode' => '8991001003002', 'name' => 'Gula Pasir Gulaku 1kg', 'stock' => 50, 'price_retail' => 16000],
            ['category' => 'Sembako', 'barcode' => '8991001003003', 'name' => 'Minyak Goreng Fortune 1L', 'stock' => 40, 'price_retail' => 18000],
            ['category' => 'Sembako', 'barcode' => '8991001003004', 'name' => 'Telur Ayam 1kg', 'stock' => 35, 'price_retail' => 28000],
            ['category' => 'Sembako', 'barcode' => '8991001003005', 'name' => 'Tepung Segitiga Biru 1kg', 'stock' => 25, 'price_retail' => 12000],
            ['category' => 'Sembako', 'barcode' => '8991001003006', 'name' => 'Garam Dolphin 500g', 'stock' => 40, 'price_retail' => 4000],

            // Rokok & Linting
            ['category' => 'Rokok & Linting', 'barcode' => '8991001004001', 'name' => 'Sampoerna Mild 16', 'stock' => 50, 'price_retail' => 30000],
            ['category' => 'Rokok & Linting', 'barcode' => '8991001004002', 'name' => 'Dji Sam Soe 12', 'stock' => 40, 'price_retail' => 25000],
            ['category' => 'Rokok & Linting', 'barcode' => '8991001004003', 'name' => 'Gudang Garam Merah 12', 'stock' => 45, 'price_retail' => 22000],
            ['category' => 'Rokok & Linting', 'barcode' => '8991001004004', 'name' => 'Marlboro Filter Black 20', 'stock' => 35, 'price_retail' => 38000],

            // Alat Tulis
            ['category' => 'Alat Tulis', 'barcode' => '8991001005001', 'name' => 'Buku Tulis Sinar Dunia 38 Lembar', 'stock' => 80, 'price_retail' => 5000],
            ['category' => 'Alat Tulis', 'barcode' => '8991001005002', 'name' => 'Bolpoin Joyko', 'stock' => 100, 'price_retail' => 3000],
            ['category' => 'Alat Tulis', 'barcode' => '8991001005003', 'name' => 'Pensil 2B Faber Castell', 'stock' => 90, 'price_retail' => 2500],
            ['category' => 'Alat Tulis', 'barcode' => '8991001005004', 'name' => 'Penghapus Joyko', 'stock' => 70, 'price_retail' => 2000],

            // Perawatan Diri
            ['category' => 'Perawatan Diri', 'barcode' => '8991001006001', 'name' => 'Pepsodent 160g', 'stock' => 50, 'price_retail' => 8000],
            ['category' => 'Perawatan Diri', 'barcode' => '8991001006002', 'name' => 'Lifebuoy Merah 100ml', 'stock' => 55, 'price_retail' => 7000],
            ['category' => 'Perawatan Diri', 'barcode' => '8991001006003', 'name' => 'Pantene Sachet', 'stock' => 100, 'price_retail' => 3000],

            // Pembersih
            ['category' => 'Pembersih', 'barcode' => '8991001007001', 'name' => 'Rinso Matic 750g', 'stock' => 30, 'price_retail' => 15000],
            ['category' => 'Pembersih', 'barcode' => '8991001007002', 'name' => 'Soklin Lantai 800ml', 'stock' => 25, 'price_retail' => 12000],
            ['category' => 'Pembersih', 'barcode' => '8991001007003', 'name' => 'Sunlight 450ml', 'stock' => 40, 'price_retail' => 5000],

            // Minuman Kemasan
            ['category' => 'Minuman Kemasan', 'barcode' => '8991001008001', 'name' => 'Good Day Cappuccino', 'stock' => 100, 'price_retail' => 2500],
            ['category' => 'Minuman Kemasan', 'barcode' => '8991001008002', 'name' => 'Kopi Kapal Api 200gr', 'stock' => 60, 'price_retail' => 3000],
            ['category' => 'Minuman Kemasan', 'barcode' => '8991001008003', 'name' => 'Milo 200gr', 'stock' => 70, 'price_retail' => 6000],
        ];

        foreach ($products as $data) {
            Product::create([
                'category_id' => $categories[$data['category']],
                'barcode' => $data['barcode'],
                'name' => $data['name'],
                'stock' => $data['stock'],
                'price_retail' => $data['price_retail'],
            ]);
        }
    }
}
