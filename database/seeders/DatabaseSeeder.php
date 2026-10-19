<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AnggotaSeeder::class,
            KegiatanSeeder::class,
            DokumentasiSeeder::class,
            PendaftaranSeeder::class,
            AdminSeeder::class,
        ]);
    }
}