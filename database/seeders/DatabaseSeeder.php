<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            CpuSeeder::class,
            MotherboardSeeder::class,
            RamSeeder::class,
            StorageSeeder::class,
            UserSeeder::class,
        ]);

    }
}
