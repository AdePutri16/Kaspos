<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('items')->insert([
            ['name' => 'Materai Rp 10.000', 'price' => 10000, 'tanggal' => now()->toDateString()],
            ['name' => 'Materai Rp 5.000', 'price' => 5000, 'tanggal' => now()->toDateString()],
            ['name' => 'Perangko Rp 5.000', 'price' => 5000, 'tanggal' => now()->toDateString()],
            ['name' => 'Perangko Rp 3.000', 'price' => 3000, 'tanggal' => now()->toDateString()],
            ['name' => 'Sampul Rp 2.000', 'price' => 2000, 'tanggal' => now()->toDateString()],
            ['name' => 'Sampul Rp 3.000', 'price' => 3000, 'tanggal' => now()->toDateString()],
            ['name' => 'Kartu Pos Rp 600', 'price' => 600, 'tanggal' => now()->toDateString()],
        ]);
    }
}
