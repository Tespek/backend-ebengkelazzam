<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\kategori_produk;
use App\Models\produk;
use Illuminate\Support\Facades\DB;

class ProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Bersihkan tabel sebelum seeding
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        produk::truncate();
        kategori_produk::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 1. Buat Kategori
        $kategoriOli = kategori_produk::create(['nama_kategori' => 'Oli & Cairan']);
        $kategoriBan = kategori_produk::create(['nama_kategori' => 'Ban Motor']);
        $kategoriSparepart = kategori_produk::create(['nama_kategori' => 'Sparepart']);
        $kategoriAksesoris = kategori_produk::create(['nama_kategori' => 'Aksesoris']);

        // 2. Buat 15 Produk
        $produks = [
            [
                'nama_produk' => 'Oli Mesin Motul 3100 1L',
                'kategori_id' => $kategoriOli->id,
                'harga' => 60000,
                'stok' => 50,
                'berat' => 1000,
                'deskripsi' => 'Oli mesin Motul 3100 Gold 15W50 kemasan 1 Liter. Cocok untuk berbagai motor 4T.',
                'gambar' => 'https://loremflickr.com/400/400/motorcycle,oil/all?lock=1',
            ],
            [
                'nama_produk' => 'Oli Gardan Yamalube 150ml',
                'kategori_id' => $kategoriOli->id,
                'harga' => 15000,
                'stok' => 100,
                'berat' => 150,
                'deskripsi' => 'Oli gardan asli Yamalube untuk motor matic Yamaha. Menjaga keawetan transmisi.',
                'gambar' => 'https://loremflickr.com/400/400/motorcycle,oil/all?lock=2',
            ],
            [
                'nama_produk' => 'Cairan Radiator Coolant Honda',
                'kategori_id' => $kategoriOli->id,
                'harga' => 35000,
                'stok' => 40,
                'berat' => 500,
                'deskripsi' => 'Radiator coolant AHM untuk mendinginkan suhu mesin motor Honda.',
                'gambar' => 'https://loremflickr.com/400/400/motorcycle,coolant/all?lock=3',
            ],
            [
                'nama_produk' => 'Ban Luar IRC 80/90-14 Tubeless',
                'kategori_id' => $kategoriBan->id,
                'harga' => 180000,
                'stok' => 20,
                'berat' => 2500,
                'deskripsi' => 'Ban luar motor matic ring 14 tubeless berkualitas dari IRC.',
                'gambar' => 'https://loremflickr.com/400/400/motorcycle,tire/all?lock=4',
            ],
            [
                'nama_produk' => 'Ban Dalam FDR Ring 14',
                'kategori_id' => $kategoriBan->id,
                'harga' => 35000,
                'stok' => 50,
                'berat' => 200,
                'deskripsi' => 'Ban dalam FDR ukuran standar untuk velg ring 14.',
                'gambar' => 'https://loremflickr.com/400/400/motorcycle,tire/all?lock=5',
            ],
            [
                'nama_produk' => 'Ban Luar Maxxis 90/90-14 Tubeless',
                'kategori_id' => $kategoriBan->id,
                'harga' => 210000,
                'stok' => 15,
                'berat' => 2600,
                'deskripsi' => 'Ban Maxxis tubeless untuk traksi maksimal dan keawetan.',
                'gambar' => 'https://loremflickr.com/400/400/motorcycle,tire/all?lock=6',
            ],
            [
                'nama_produk' => 'Busi NGK CR7E',
                'kategori_id' => $kategoriSparepart->id,
                'harga' => 25000,
                'stok' => 100,
                'berat' => 50,
                'deskripsi' => 'Busi original NGK untuk performa pengapian yang maksimal.',
                'gambar' => 'https://loremflickr.com/400/400/sparkplug,motorcycle/all?lock=7',
            ],
            [
                'nama_produk' => 'Kampas Rem Depan Honda Genuine',
                'kategori_id' => $kategoriSparepart->id,
                'harga' => 55000,
                'stok' => 30,
                'berat' => 150,
                'deskripsi' => 'Kampas rem (Brake Pad) depan original AHM.',
                'gambar' => 'https://loremflickr.com/400/400/brakepad,motorcycle/all?lock=8',
            ],
            [
                'nama_produk' => 'Kampas Rem Belakang Yamaha',
                'kategori_id' => $kategoriSparepart->id,
                'harga' => 45000,
                'stok' => 40,
                'berat' => 150,
                'deskripsi' => 'Kampas rem tromol original Yamaha untuk pengereman presisi.',
                'gambar' => 'https://loremflickr.com/400/400/brake,motorcycle/all?lock=9',
            ],
            [
                'nama_produk' => 'Aki Yuasa YTZ5S Kering',
                'kategori_id' => $kategoriSparepart->id,
                'harga' => 250000,
                'stok' => 15,
                'berat' => 1800,
                'deskripsi' => 'Aki kering Yuasa YTZ5S. Tahan lama dan bebas perawatan.',
                'gambar' => 'https://loremflickr.com/400/400/battery,motorcycle/all?lock=10',
            ],
            [
                'nama_produk' => 'Rantai Motor SSS 428H-104',
                'kategori_id' => $kategoriSparepart->id,
                'harga' => 130000,
                'stok' => 20,
                'berat' => 1500,
                'deskripsi' => 'Rantai SSS Heavy Duty ukuran 428H untuk daya tahan tinggi.',
                'gambar' => 'https://loremflickr.com/400/400/chain,motorcycle/all?lock=11',
            ],
            [
                'nama_produk' => 'Filter Udara Honda Beat FI',
                'kategori_id' => $kategoriSparepart->id,
                'harga' => 40000,
                'stok' => 25,
                'berat' => 100,
                'deskripsi' => 'Filter udara original AHM untuk Honda Beat FI.',
                'gambar' => 'https://loremflickr.com/400/400/filter,motorcycle/all?lock=12',
            ],
            [
                'nama_produk' => 'Lampu Depan LED Osram',
                'kategori_id' => $kategoriAksesoris->id,
                'harga' => 65000,
                'stok' => 40,
                'berat' => 50,
                'deskripsi' => 'Lampu LED Osram warna putih terang, hemat daya.',
                'gambar' => 'https://loremflickr.com/400/400/headlight,motorcycle/all?lock=13',
            ],
            [
                'nama_produk' => 'Spion Tomok V2 Full CNC',
                'kategori_id' => $kategoriAksesoris->id,
                'harga' => 85000,
                'stok' => 15,
                'berat' => 300,
                'deskripsi' => 'Spion variasi model Tomok V2 berbahan CNC, tampilan elegan.',
                'gambar' => 'https://loremflickr.com/400/400/mirror,motorcycle/all?lock=14',
            ],
            [
                'nama_produk' => 'Handgrip RCB Karet Universal',
                'kategori_id' => $kategoriAksesoris->id,
                'harga' => 75000,
                'stok' => 20,
                'berat' => 150,
                'deskripsi' => 'Handgrip Racing Boy empuk dan nyaman digunakan sehari-hari.',
                'gambar' => 'https://loremflickr.com/400/400/handlebar,motorcycle/all?lock=15',
            ]
        ];

        foreach ($produks as $produk) {
            produk::create($produk);
        }
        $this->command->info('create success!');
    }
}
