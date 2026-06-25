<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use Illuminate\Support\Facades\DB;


class OrderItemSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('order_items')->insert([
    'order_id' => 1,
    'menu_code' => 'FD001',
    'menu_name' => 'ข้าวผัดกุ้ง',
    'quantity' => 2,
    'unit_price' => 125.00,
    'subtotal' => 250.00,
    'note' => 'ไม่ใส่ต้นหอม',
    'item_status' => 'Served',
    'created_at' => now()
]);
    }
}