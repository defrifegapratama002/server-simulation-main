<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Ram;

class RamSeeder extends Seeder
{
    public function run(): void
    {
        Ram::insert([
            [
                'name' => 'Corsair Vengeance LPX 16GB',
                'type' => 'DDR4',
                'capacity' => 16,
                'speed' => 3200,
                'price' => 750000,
            ],
            [
                'name' => 'G.Skill Trident Z 32GB',
                'type' => 'DDR5',
                'capacity' => 32,
                'speed' => 6000,
                'price' => 2200000,
            ],
            [
                'name' => 'Kingston Fury Beast 8GB',
                'type' => 'DDR4',
                'capacity' => 8,
                'speed' => 2666,
                'price' => 450000,
            ],
        ]);
    }
}
