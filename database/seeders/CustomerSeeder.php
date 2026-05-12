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
                'name' => 'Budi Santoso',
                'email' => 'budi.santoso@gmail.com',
                'password' => Hash::make('password'),
                'no_hp' => '081234567890',
                'alamat' => 'Jl. palo No. 12',
                'kota' => 'Lhokseumawe',
                'provinsi' => 'Aceh',
            ],
            [
                'name' => 'Siti Rahayu',
                'email' => 'siti.rahayu@gmail.com',
                'password' => Hash::make('password'),
                'no_hp' => '082345678901',
                'alamat' => 'Jl. semap No. 45',
                'kota' => 'Lhokseumawe',
                'provinsi' => 'Aceh',
            ],
            [
                'name' => 'Ahmad Fauzi',
                'email' => 'ahmad.fauzi@yahoo.com',
                'password' => Hash::make('password'),
                'no_hp' => '083456789012',
                'alamat' => 'Jl. phat No. 7',
                'kota' => 'Lhokseumawe',
                'provinsi' => 'Aceh',
            ],
            [
                'name' => 'Dewi Lestari',
                'email' => 'dewi.lestari@gmail.com',
                'password' => Hash::make('password'),
                'no_hp' => '084567890123',
                'alamat' => 'Jl. pani No. 22',
                'kota' => 'Lhokseumawe',
                'provinsi' => 'Aceh',
            ],
            [
                'name' => 'Doni Kurniawan',
                'email' => 'doni.kurniawan@gmail.com',
                'password' => Hash::make('password'),
                'no_hp' => '089012345678',
                'alamat' => 'Jl. Raya Bogor No. 55',
                'kota' => 'Lhokseumawe',
                'provinsi' => 'Aceh',
            ],
            [
                'name' => 'Fitri Handayani',
                'email' => 'fitri.handayani@gmail.com',
                'password' => Hash::make('password'),
                'no_hp' => '081122334455',
                'alamat' => 'Jl. Cendana No. 17',
                'kota' => 'Lhokseumawe',
                'provinsi' => 'Aceh',
            ],
        ];

        foreach ($customers as $data) {
            customer::firstOrCreate(
                ['email' => $data['email']],
                $data
            );
        }

        $this->command->info('create success!');
    }
}
