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
                'nama_bengkel' => 'E-Bengkel Azzam',
                'alamat' => 'Blang Pulo, Kec. Muara Satu, Kota Lhokseumawe, Aceh',
                'kota' => 'Lhokseumawe',
                'provinsi' => 'Aceh',
                'no_hp' => '02276354768',
            ]
        );

        $this->command->info('create Setting success!');
    }
}
