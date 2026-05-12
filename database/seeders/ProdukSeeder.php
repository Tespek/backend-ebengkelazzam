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
                'gambar' => 'produks/produk_1.jpg',
            ],
            [
                'nama_produk' => 'Oli Gardan Yamalube 150ml',
                'kategori_id' => $kategoriOli->id,
                'harga' => 15000,
                'stok' => 100,
                'berat' => 150,
                'deskripsi' => 'Oli gardan asli Yamalube untuk motor matic Yamaha. Menjaga keawetan transmisi.',
                'gambar' => 'produks/produk_2.jpg',
            ],
            [
                'nama_produk' => 'Cairan Radiator Coolant Honda',
                'kategori_id' => $kategoriOli->id,
                'harga' => 35000,
                'stok' => 40,
                'berat' => 500,
                'deskripsi' => 'Radiator coolant AHM untuk mendinginkan suhu mesin motor Honda.',
                'gambar' => 'produks/produk_3.jpg',
            ],
            [
                'nama_produk' => 'Ban Luar IRC 80/90-14 Tubeless',
                'kategori_id' => $kategoriBan->id,
                'harga' => 180000,
                'stok' => 20,
                'berat' => 2500,
                'deskripsi' => 'Ban luar motor matic ring 14 tubeless berkualitas dari IRC.',
                'gambar' => 'produks/produk_4.jpg',
            ],
            [
                'nama_produk' => 'Ban Dalam FDR Ring 14',
                'kategori_id' => $kategoriBan->id,
                'harga' => 35000,
                'stok' => 50,
                'berat' => 200,
                'deskripsi' => 'Ban dalam FDR ukuran standar untuk velg ring 14.',
                'gambar' => 'produks/produk_5.jpg',
            ],
            [
                'nama_produk' => 'Ban Luar Maxxis 90/90-14 Tubeless',
                'kategori_id' => $kategoriBan->id,
                'harga' => 210000,
                'stok' => 15,
                'berat' => 2600,
                'deskripsi' => 'Ban Maxxis tubeless untuk traksi maksimal dan keawetan.',
                'gambar' => 'produks/produk_6.jpg',
            ],
            [
                'nama_produk' => 'Busi NGK CR7E',
                'kategori_id' => $kategoriSparepart->id,
                'harga' => 25000,
                'stok' => 100,
                'berat' => 50,
                'deskripsi' => 'Busi original NGK untuk performa pengapian yang maksimal.',
                'gambar' => 'produks/produk_7.jpg',
            ],
            [
                'nama_produk' => 'Kampas Rem Depan Honda Genuine',
                'kategori_id' => $kategoriSparepart->id,
                'harga' => 55000,
                'stok' => 30,
                'berat' => 150,
                'deskripsi' => 'Kampas rem (Brake Pad) depan original AHM.',
                'gambar' => 'produks/produk_8.jpg',
            ],
            [
                'nama_produk' => 'Kampas Rem Belakang Yamaha',
                'kategori_id' => $kategoriSparepart->id,
                'harga' => 45000,
                'stok' => 40,
                'berat' => 150,
                'deskripsi' => 'Kampas rem tromol original Yamaha untuk pengereman presisi.',
                'gambar' => 'produks/produk_9.jpg',
            ],
            [
                'nama_produk' => 'Aki Yuasa YTZ5S Kering',
                'kategori_id' => $kategoriSparepart->id,
                'harga' => 250000,
                'stok' => 15,
                'berat' => 1800,
                'deskripsi' => 'Aki kering Yuasa YTZ5S. Tahan lama dan bebas perawatan.',
                'gambar' => 'produks/produk_10.jpg',
            ],
            [
                'nama_produk' => 'Rantai Motor SSS 428H-104',
                'kategori_id' => $kategoriSparepart->id,
                'harga' => 130000,
                'stok' => 20,
                'berat' => 1500,
                'deskripsi' => 'Rantai SSS Heavy Duty ukuran 428H untuk daya tahan tinggi.',
                'gambar' => 'produks/produk_11.jpg',
            ],
            [
                'nama_produk' => 'Filter Udara Honda Beat FI',
                'kategori_id' => $kategoriSparepart->id,
                'harga' => 40000,
                'stok' => 25,
                'berat' => 100,
                'deskripsi' => 'Filter udara original AHM untuk Honda Beat FI.',
                'gambar' => 'produks/produk_12.jpg',
            ],
            [
                'nama_produk' => 'Lampu Depan LED Osram',
                'kategori_id' => $kategoriAksesoris->id,
                'harga' => 65000,
                'stok' => 40,
                'berat' => 50,
                'deskripsi' => 'Lampu LED Osram warna putih terang, hemat daya.',
                'gambar' => 'produks/produk_13.jpg',
            ],
            [
                'nama_produk' => 'Spion Tomok V2 Full CNC',
                'kategori_id' => $kategoriAksesoris->id,
                'harga' => 85000,
                'stok' => 15,
                'berat' => 300,
                'deskripsi' => 'Spion variasi model Tomok V2 berbahan CNC, tampilan elegan.',
                'gambar' => 'produks/produk_14.jpg',
            ],
            [
                'nama_produk' => 'Handgrip RCB Karet Universal',
                'kategori_id' => $kategoriAksesoris->id,
                'harga' => 75000,
                'stok' => 20,
                'berat' => 150,
                'deskripsi' => 'Handgrip Racing Boy empuk dan nyaman digunakan sehari-hari.',
                'gambar' => 'produks/produk_15.jpg',
            ]
        ];

        foreach ($produks as $produk) {
            produk::create($produk);
        }
        $this->command->info('create success!');
    }
}
