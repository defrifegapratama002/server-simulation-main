<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Motherboard;

class MotherboardSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $motherboards = [
            [
                'name' => 'Supermicro X12DPi-N6',
                'socket' => 'LGA4189',
                'ram_type' => 'DDR4 ECC',
                'ram_slots' => 16,
                'storage_interface' => 'SATA/NVMe',
                'price' => 1200.00,
            ],
            [
                'name' => 'ASUS Pro WS WRX80E-SAGE SE WIFI',
                'socket' => 'sWRX8',
                'ram_type' => 'DDR4 ECC',
                'ram_slots' => 8,
                'storage_interface' => 'SATA/NVMe',
                'price' => 950.00,
            ],
            [
                'name' => 'Gigabyte MZ72-HB0',
                'socket' => 'SP3',
                'ram_type' => 'DDR4 ECC',
                'ram_slots' => 16,
                'storage_interface' => 'SAS/SATA',
                'price' => 1300.00,
            ],
            [
                'name' => 'Dell PowerEdge R750 Motherboard',
                'socket' => 'LGA4189',
                'ram_type' => 'DDR5 ECC',
                'ram_slots' => 12,
                'storage_interface' => 'SATA/NVMe',
                'price' => 1500.00,
            ],
        ];

        foreach ($motherboards as $mb) {
            Motherboard::create($mb);
        }
    }
}
