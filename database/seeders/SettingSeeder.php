<?php

namespace Database\Seeders;

use App\Models\setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        setting::firstOrCreate(
            ['id' => 1],
            [
                'nama_bengkel' => 'eBengkel Workshop',
                'alamat'       => 'Jl. Raya Otomotif No. 99',
                'kota'         => 'Bandung',
                'provinsi'     => 'Jawa Barat',
                'no_hp'        => '022-1234567',
            ]
        );

        $this->command->info('✅ Setting bengkel berhasil dibuat.');
    }
}
