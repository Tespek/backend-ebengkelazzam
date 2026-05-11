<?php

namespace Database\Seeders;

use App\Models\JenisService;
use Illuminate\Database\Seeder;

class JenisServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'nama_service'       => 'Ganti Oli Mesin',
                'harga_estimasi_min' => 75000,
                'harga_estimasi_max' => 150000,
            ],
            [
                'nama_service'       => 'Tune Up Ringan',
                'harga_estimasi_min' => 150000,
                'harga_estimasi_max' => 300000,
            ],
            [
                'nama_service'       => 'Tune Up Berat',
                'harga_estimasi_min' => 300000,
                'harga_estimasi_max' => 600000,
            ],
            [
                'nama_service'       => 'Ganti Ban',
                'harga_estimasi_min' => 200000,
                'harga_estimasi_max' => 800000,
            ],
            [
                'nama_service'       => 'Servis Rem',
                'harga_estimasi_min' => 100000,
                'harga_estimasi_max' => 350000,
            ],
            [
                'nama_service'       => 'Servis AC Kendaraan',
                'harga_estimasi_min' => 200000,
                'harga_estimasi_max' => 500000,
            ],
            [
                'nama_service'       => 'Ganti Aki',
                'harga_estimasi_min' => 300000,
                'harga_estimasi_max' => 700000,
            ],
            [
                'nama_service'       => 'Servis Kelistrikan',
                'harga_estimasi_min' => 150000,
                'harga_estimasi_max' => 400000,
            ],
            [
                'nama_service'       => 'Spooring & Balancing',
                'harga_estimasi_min' => 150000,
                'harga_estimasi_max' => 300000,
            ],
            [
                'nama_service'       => 'Cuci & Poles Kendaraan',
                'harga_estimasi_min' => 50000,
                'harga_estimasi_max' => 200000,
            ],
        ];

        foreach ($services as $data) {
            JenisService::firstOrCreate(
                ['nama_service' => $data['nama_service']],
                $data
            );
        }

        $this->command->info('✅ 10 jenis service berhasil dibuat.');
    }
}
