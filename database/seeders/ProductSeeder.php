<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            // Elektronik
            [
                'category_id' => 1,
                'name' => 'Smartphone Android',
                'sku' => 'ELEC-001',
                'slug' => Str::slug('Smartphone Android'),
                'description' => 'Smartphone Android terbaru dengan spesifikasi unggulan',
                'price' => 3500000,
                'cost' => 2500000,
                'stock' => 50,
                'reorder_level' => 10,
                'image' => null,
                'is_active' => true,
            ],
            [
                'category_id' => 1,
                'name' => 'Laptop Gaming',
                'sku' => 'ELEC-002',
                'slug' => Str::slug('Laptop Gaming'),
                'description' => 'Laptop gaming dengan performa tinggi',
                'price' => 15000000,
                'cost' => 10000000,
                'stock' => 20,
                'reorder_level' => 5,
                'image' => null,
                'is_active' => true,
            ],
            [
                'category_id' => 1,
                'name' => 'Headphone Wireless',
                'sku' => 'ELEC-003',
                'slug' => Str::slug('Headphone Wireless'),
                'description' => 'Headphone wireless berkualitas audio tinggi',
                'price' => 1200000,
                'cost' => 800000,
                'stock' => 100,
                'reorder_level' => 20,
                'image' => null,
                'is_active' => true,
            ],
            // Pakaian
            [
                'category_id' => 2,
                'name' => 'Kaos Oblong Pria',
                'sku' => 'PAKA-001',
                'slug' => Str::slug('Kaos Oblong Pria'),
                'description' => 'Kaos oblong pria berkualitas katun premium',
                'price' => 150000,
                'cost' => 80000,
                'stock' => 200,
                'reorder_level' => 50,
                'image' => null,
                'is_active' => true,
            ],
            [
                'category_id' => 2,
                'name' => 'Celana Jeans',
                'sku' => 'PAKA-002',
                'slug' => Str::slug('Celana Jeans'),
                'description' => 'Celana jeans pria warna biru standar',
                'price' => 350000,
                'cost' => 200000,
                'stock' => 80,
                'reorder_level' => 20,
                'image' => null,
                'is_active' => true,
            ],
            [
                'category_id' => 2,
                'name' => 'Dress Wanita',
                'sku' => 'PAKA-003',
                'slug' => Str::slug('Dress Wanita'),
                'description' => 'Dress wanita casual dan elegan',
                'price' => 450000,
                'cost' => 250000,
                'stock' => 60,
                'reorder_level' => 15,
                'image' => null,
                'is_active' => true,
            ],
            // Makanan & Minuman
            [
                'category_id' => 3,
                'name' => 'Minyak Goreng 2L',
                'sku' => 'MAKA-001',
                'slug' => Str::slug('Minyak Goreng 2L'),
                'description' => 'Minyak goreng berkualitas 2 liter',
                'price' => 35000,
                'cost' => 25000,
                'stock' => 150,
                'reorder_level' => 40,
                'image' => null,
                'is_active' => true,
            ],
            [
                'category_id' => 3,
                'name' => 'Beras Premium 5kg',
                'sku' => 'MAKA-002',
                'slug' => Str::slug('Beras Premium 5kg'),
                'description' => 'Beras premium putih 5 kilogram',
                'price' => 120000,
                'cost' => 85000,
                'stock' => 100,
                'reorder_level' => 30,
                'image' => null,
                'is_active' => true,
            ],
            [
                'category_id' => 3,
                'name' => 'Kopi Premium 250g',
                'sku' => 'MAKA-003',
                'slug' => Str::slug('Kopi Premium 250g'),
                'description' => 'Kopi premium bubuk 250 gram',
                'price' => 85000,
                'cost' => 50000,
                'stock' => 75,
                'reorder_level' => 20,
                'image' => null,
                'is_active' => true,
            ],
            // Peralatan Rumah Tangga
            [
                'category_id' => 4,
                'name' => 'Panci Set Stainless',
                'sku' => 'PERA-001',
                'slug' => Str::slug('Panci Set Stainless'),
                'description' => 'Set panci stainless steel lengkap',
                'price' => 450000,
                'cost' => 300000,
                'stock' => 40,
                'reorder_level' => 10,
                'image' => null,
                'is_active' => true,
            ],
            [
                'category_id' => 4,
                'name' => 'Gelas Set 6 Pcs',
                'sku' => 'PERA-002',
                'slug' => Str::slug('Gelas Set 6 Pcs'),
                'description' => 'Set gelas minum 6 pieces',
                'price' => 120000,
                'cost' => 70000,
                'stock' => 80,
                'reorder_level' => 20,
                'image' => null,
                'is_active' => true,
            ],
            // Kesehatan & Kecantikan
            [
                'category_id' => 5,
                'name' => 'Sabun Mandi Liquid 500ml',
                'sku' => 'KESH-001',
                'slug' => Str::slug('Sabun Mandi Liquid 500ml'),
                'description' => 'Sabun mandi cair premium 500 ml',
                'price' => 45000,
                'cost' => 25000,
                'stock' => 120,
                'reorder_level' => 30,
                'image' => null,
                'is_active' => true,
            ],
            [
                'category_id' => 5,
                'name' => 'Shampoo Premium 200ml',
                'sku' => 'KESH-002',
                'slug' => Str::slug('Shampoo Premium 200ml'),
                'description' => 'Shampoo premium untuk semua jenis rambut',
                'price' => 65000,
                'cost' => 40000,
                'stock' => 100,
                'reorder_level' => 25,
                'image' => null,
                'is_active' => true,
            ],
        ];

        foreach ($products as $product) {
            DB::table('products')->insert(array_merge($product, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}
