<?php

namespace Database\Seeders;

use App\Models\customer;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        $customers = [
            [
                'name'     => 'Budi Santoso',
                'email'    => 'budi.santoso@gmail.com',
                'password' => Hash::make('password'),
                'no_hp'    => '081234567890',
                'alamat'   => 'Jl. Merdeka No. 12',
                'kota'     => 'Bandung',
                'provinsi' => 'Jawa Barat',
            ],
            [
                'name'     => 'Siti Rahayu',
                'email'    => 'siti.rahayu@gmail.com',
                'password' => Hash::make('password'),
                'no_hp'    => '082345678901',
                'alamat'   => 'Jl. Sudirman No. 45',
                'kota'     => 'Jakarta',
                'provinsi' => 'DKI Jakarta',
            ],
            [
                'name'     => 'Ahmad Fauzi',
                'email'    => 'ahmad.fauzi@yahoo.com',
                'password' => Hash::make('password'),
                'no_hp'    => '083456789012',
                'alamat'   => 'Jl. Diponegoro No. 7',
                'kota'     => 'Surabaya',
                'provinsi' => 'Jawa Timur',
            ],
            [
                'name'     => 'Dewi Lestari',
                'email'    => 'dewi.lestari@gmail.com',
                'password' => Hash::make('password'),
                'no_hp'    => '084567890123',
                'alamat'   => 'Jl. Gatot Subroto No. 22',
                'kota'     => 'Semarang',
                'provinsi' => 'Jawa Tengah',
            ],
            [
                'name'     => 'Rizky Pratama',
                'email'    => 'rizky.pratama@gmail.com',
                'password' => Hash::make('password'),
                'no_hp'    => '085678901234',
                'alamat'   => 'Jl. Ahmad Yani No. 88',
                'kota'     => 'Yogyakarta',
                'provinsi' => 'DI Yogyakarta',
            ],
            [
                'name'     => 'Nurul Hidayah',
                'email'    => 'nurul.hidayah@gmail.com',
                'password' => Hash::make('password'),
                'no_hp'    => '086789012345',
                'alamat'   => 'Jl. Pahlawan No. 3',
                'kota'     => 'Medan',
                'provinsi' => 'Sumatera Utara',
            ],
            [
                'name'     => 'Hendra Wijaya',
                'email'    => 'hendra.wijaya@gmail.com',
                'password' => Hash::make('password'),
                'no_hp'    => '087890123456',
                'alamat'   => 'Jl. Imam Bonjol No. 15',
                'kota'     => 'Makassar',
                'provinsi' => 'Sulawesi Selatan',
            ],
            [
                'name'     => 'Rina Marlina',
                'email'    => 'rina.marlina@gmail.com',
                'password' => Hash::make('password'),
                'no_hp'    => '088901234567',
                'alamat'   => 'Jl. Veteran No. 9',
                'kota'     => 'Palembang',
                'provinsi' => 'Sumatera Selatan',
            ],
            [
                'name'     => 'Doni Kurniawan',
                'email'    => 'doni.kurniawan@gmail.com',
                'password' => Hash::make('password'),
                'no_hp'    => '089012345678',
                'alamat'   => 'Jl. Raya Bogor No. 55',
                'kota'     => 'Bogor',
                'provinsi' => 'Jawa Barat',
            ],
            [
                'name'     => 'Fitri Handayani',
                'email'    => 'fitri.handayani@gmail.com',
                'password' => Hash::make('password'),
                'no_hp'    => '081122334455',
                'alamat'   => 'Jl. Cendana No. 17',
                'kota'     => 'Depok',
                'provinsi' => 'Jawa Barat',
            ],
        ];

        foreach ($customers as $data) {
            customer::firstOrCreate(
                ['email' => $data['email']],
                $data
            );
        }

        $this->command->info('✅ 10 customer berhasil dibuat.');
    }
}
