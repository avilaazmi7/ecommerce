<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class IndonesiaSeeder extends Seeder
{
    public function run(): void
    {
        // Jalankan seluruh seeder resmi Laravolt Indonesia
        $this->call([
            \Laravolt\Indonesia\Seeds\ProvincesSeeder::class,
            \Laravolt\Indonesia\Seeds\CitiesSeeder::class,
            \Laravolt\Indonesia\Seeds\DistrictsSeeder::class,
            \Laravolt\Indonesia\Seeds\VillagesSeeder::class,
        ]);
    }
}
