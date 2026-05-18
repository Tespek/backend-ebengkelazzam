<?php

namespace Database\Seeders;

use App\Models\setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        setting::updateOrCreate(
            ['id' => 1],
            [
                'nama_bengkel' => 'Bengkel Azzam',
                'alamat'       => 'Blang Pulo depan masjid munawroh',
                'kota'         => 'Lhokseumawe',
                'provinsi'     => 'Aceh',
                'no_hp'        => '02276354768',
            ]
        );

        $this->command->info('create Setting success!');
    }
}
