<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Elektronik',
                'slug' => Str::slug('Elektronik'),
                'description' => 'Kategori untuk produk elektronik dan gadget',
                'image' => null,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Pakaian',
                'slug' => Str::slug('Pakaian'),
                'description' => 'Kategori untuk berbagai jenis pakaian',
                'image' => null,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Makanan & Minuman',
                'slug' => Str::slug('Makanan & Minuman'),
                'description' => 'Kategori untuk produk makanan dan minuman',
                'image' => null,
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Peralatan Rumah Tangga',
                'slug' => Str::slug('Peralatan Rumah Tangga'),
                'description' => 'Kategori untuk peralatan rumah tangga',
                'image' => null,
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'name' => 'Kesehatan & Kecantikan',
                'slug' => Str::slug('Kesehatan & Kecantikan'),
                'description' => 'Kategori untuk produk kesehatan dan kecantikan',
                'image' => null,
                'is_active' => true,
                'sort_order' => 5,
            ],
        ];

        foreach ($categories as $category) {
            DB::table('categories')->insert(array_merge($category, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}
