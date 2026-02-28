<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CustomerSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $customers = [
            [
                'name' => 'PT Toko Maju Jaya',
                'email' => 'toko.maju@example.com',
                'phone' => '0812345678901',
                'address' => 'Jl. Merdeka No. 123',
                'city' => 'Jakarta',
                'province' => 'DKI Jakarta',
                'postal_code' => '12000',
                'credit_limit' => 100000000,
                'outstanding_balance' => 0,
                'customer_type' => 'wholesale',
                'is_active' => true,
            ],
            [
                'name' => 'Toko Kelontong Pak Hendra',
                'email' => 'toko.hendra@example.com',
                'phone' => '0821987654321',
                'address' => 'Jl. Ahmad Yani No. 45',
                'city' => 'Bandung',
                'province' => 'Jawa Barat',
                'postal_code' => '40000',
                'credit_limit' => 50000000,
                'outstanding_balance' => 0,
                'customer_type' => 'wholesale',
                'is_active' => true,
            ],
            [
                'name' => 'Siti Nurhaliza',
                'email' => 'siti.nur@example.com',
                'phone' => '0856789012345',
                'address' => 'Jl. Gatot Subroto No. 789',
                'city' => 'Surabaya',
                'province' => 'Jawa Timur',
                'postal_code' => '60000',
                'credit_limit' => 0,
                'outstanding_balance' => 0,
                'customer_type' => 'retail',
                'is_active' => true,
            ],
            [
                'name' => 'Rudi Hermawan',
                'email' => 'rudi.hermawan@example.com',
                'phone' => '0867890123456',
                'address' => 'Jl. Diponegoro No. 321',
                'city' => 'Medan',
                'province' => 'Sumatera Utara',
                'postal_code' => '20000',
                'credit_limit' => 0,
                'outstanding_balance' => 0,
                'customer_type' => 'retail',
                'is_active' => true,
            ],
            [
                'name' => 'Ibu Sari Supermarket',
                'email' => 'ibu.sari@example.com',
                'phone' => '0878901234567',
                'address' => 'Jl. Sudirman No. 555',
                'city' => 'Yogyakarta',
                'province' => 'DI Yogyakarta',
                'postal_code' => '55000',
                'credit_limit' => 75000000,
                'outstanding_balance' => 0,
                'customer_type' => 'wholesale',
                'is_active' => true,
            ],
            [
                'name' => 'Budi Santoso',
                'email' => 'budi.santoso@example.com',
                'phone' => '0889012345678',
                'address' => 'Jl. Panglima Sudirman No. 100',
                'city' => 'Semarang',
                'province' => 'Jawa Tengah',
                'postal_code' => '50000',
                'credit_limit' => 0,
                'outstanding_balance' => 0,
                'customer_type' => 'retail',
                'is_active' => true,
            ],
        ];

        foreach ($customers as $customer) {
            DB::table('customers')->insert(array_merge($customer, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}
