<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TransactionSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $transactions = [
            [
                'user_id' => 1,
                'customer_id' => 1,
                'transaction_number' => 'TRX-2026-001',
                'payment_method' => 'transfer',
                'subtotal' => 3500000,
                'tax' => 525000,
                'discount' => 0,
                'total' => 4025000,
                'amount_paid' => 4025000,
                'change' => 0,
                'status' => 'completed',
                'notes' => 'Pembelian smartphone untuk reseller',
                'created_at' => Carbon::now()->subDays(10),
                'updated_at' => Carbon::now()->subDays(10),
            ],
            [
                'user_id' => 3,
                'customer_id' => 3,
                'transaction_number' => 'TRX-2026-002',
                'payment_method' => 'cash',
                'subtotal' => 1500000,
                'tax' => 225000,
                'discount' => 0,
                'total' => 1725000,
                'amount_paid' => 1725000,
                'change' => 0,
                'status' => 'completed',
                'notes' => 'Pembelian elektronik',
                'created_at' => Carbon::now()->subDays(7),
                'updated_at' => Carbon::now()->subDays(7),
            ],
            [
                'user_id' => 3,
                'customer_id' => 4,
                'transaction_number' => 'TRX-2026-003',
                'payment_method' => 'cash',
                'subtotal' => 600000,
                'tax' => 90000,
                'discount' => 50000,
                'total' => 640000,
                'amount_paid' => 640000,
                'change' => 0,
                'status' => 'completed',
                'notes' => 'Pembelian pakaian',
                'created_at' => Carbon::now()->subDays(5),
                'updated_at' => Carbon::now()->subDays(5),
            ],
            [
                'user_id' => 4,
                'customer_id' => 2,
                'transaction_number' => 'TRX-2026-004',
                'payment_method' => 'transfer',
                'subtotal' => 5000000,
                'tax' => 750000,
                'discount' => 250000,
                'total' => 5500000,
                'amount_paid' => 5500000,
                'change' => 0,
                'status' => 'completed',
                'notes' => 'Pembelian grosir mingguan',
                'created_at' => Carbon::now()->subDays(3),
                'updated_at' => Carbon::now()->subDays(3),
            ],
            [
                'user_id' => 3,
                'customer_id' => null,
                'transaction_number' => 'TRX-2026-005',
                'payment_method' => 'cash',
                'subtotal' => 225000,
                'tax' => 33750,
                'discount' => 0,
                'total' => 258750,
                'amount_paid' => 300000,
                'change' => 41250,
                'status' => 'completed',
                'notes' => 'Pembelian makanan',
                'created_at' => Carbon::now()->subDay(),
                'updated_at' => Carbon::now()->subDay(),
            ],
            [
                'user_id' => 4,
                'customer_id' => 5,
                'transaction_number' => 'TRX-2026-006',
                'payment_method' => 'credit_card',
                'subtotal' => 2000000,
                'tax' => 300000,
                'discount' => 100000,
                'total' => 2200000,
                'amount_paid' => 2200000,
                'change' => 0,
                'status' => 'completed',
                'notes' => 'Pembelian peralatan rumah tangga',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($transactions as $transaction) {
            DB::table('transactions')->insert($transaction);
        }
    }
}
