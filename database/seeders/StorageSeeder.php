<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Storage;

class StorageSeeder extends Seeder
{
    public function run(): void
    {
        Storage::insert([
            [
                'name' => 'Samsung 970 EVO Plus 1TB',
                'type' => 'NVMe',
                'capacity' => 1000, // dalam GB
                'price' => 1800000,
            ],
            [
                'name' => 'Seagate Barracuda 2TB',
                'type' => 'SATA',
                'capacity' => 2000,
                'price' => 900000,
            ],
            [
                'name' => 'WD Blue 500GB SSD',
                'type' => 'SATA',
                'capacity' => 500,
                'price' => 650000,
            ],
        ]);
    }
}
