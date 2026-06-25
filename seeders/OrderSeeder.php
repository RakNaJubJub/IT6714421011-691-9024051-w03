<?php
namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use Illuminate\Support\Facades\DB;


class OrderSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('orders')->insert([
    'customer_id' => 1,
    'order_date' => '2026-06-25',
    'total_price' => 250.00,
    'discount' => 20.00,
    'vat' => 16.10,
    'net_price' => 246.10,
    'payment_method' => 'Cash',
    'status' => 'Completed',
    'created_at' => now()
]);

    }
}