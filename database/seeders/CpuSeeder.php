<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Cpu;

class CpuSeeder extends Seeder
{
    public function run(): void
    {
        Cpu::create(['name' => 'Intel Core i5-12400', 'socket' => 'LGA1700', 'price' => 2800000]);
        Cpu::create(['name' => 'Intel Core i7-13700K', 'socket' => 'LGA1700', 'price' => 6500000]);
        Cpu::create(['name' => 'AMD Ryzen 5 7600X', 'socket' => 'AM5', 'price' => 3500000]);
        Cpu::create(['name' => 'AMD Ryzen 9 7950X', 'socket' => 'AM5', 'price' => 9000000]);
    }
}