<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            PengaturanSeeder::class,
            PimpinanSeeder::class,
            CabangRantingSeeder::class,
            MajelisSeeder::class,
            AmalUsahaSeeder::class,
            BeritaSeeder::class,
            KegiatanSeeder::class,
            SuratSeeder::class,
        ]);
    }
}
