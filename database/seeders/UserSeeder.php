<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Admin User',
                'email' => 'Attalarsyagt@gmail.com',
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
                'remember_token' => null,
                'phone' => '081234567890',
                'role' => 'admin',
                'is_active' => true,
                'avatar' => null,
            ],
            [
                'name' => 'Manager Toko',
                'email' => 'manager@example.com',
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
                'remember_token' => null,
                'phone' => '082345678901',
                'role' => 'manager',
                'is_active' => true,
                'avatar' => null,
            ],
            [
                'name' => 'Kasir 1',
                'email' => 'kasir1@example.com',
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
                'remember_token' => null,
                'phone' => '083456789012',
                'role' => 'cashier',
                'is_active' => true,
                'avatar' => null,
            ],
            [
                'name' => 'Kasir 2',
                'email' => 'kasir2@example.com',
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
                'remember_token' => null,
                'phone' => '084567890123',
                'role' => 'cashier',
                'is_active' => true,
                'avatar' => null,
            ],
            [
                'name' => 'Staff Gudang',
                'email' => 'staff@example.com',
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
                'remember_token' => null,
                'phone' => '085678901234',
                'role' => 'staff',
                'is_active' => true,
                'avatar' => null,
            ],
        ];

        foreach ($users as $user) {
            DB::table('users')->insert(array_merge($user, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}
