<?php
namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use Illuminate\Support\Facades\DB;


class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('customers')->insert([
        'first_name' => 'สมชาย',
        'last_name' => 'ใจดี',
        'email' => 'somchai@example.com',
        'phone' => '0812345678',
        'address' => 'อุบลราชธานี',
        'gender' => 'Male',
        'birth_date' => '2003-05-10',
        'member_level' => 'Gold',
        'created_at' => now()
]);
    }
}