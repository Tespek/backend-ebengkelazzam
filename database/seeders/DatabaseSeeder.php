<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            SettingSeeder::class,
            CustomerSeeder::class,
            JenisServiceSeeder::class,
            ProdukSeeder::class,
            OrderSeeder::class,
        ]);
    }
}
