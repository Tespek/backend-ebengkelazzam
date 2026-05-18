<?php

namespace Database\Seeders;

use App\Models\customer;
use App\Models\order_items;
use App\Models\orders;
use App\Models\payments;
use App\Models\produk;
use App\Models\tracking_details;
use App\Models\trackings;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class OrderSeeder extends Seeder
{
    /**
     * Tentukan kurir berdasarkan kota tujuan.
     * Lhokseumawe → MAXIM atau GRAB
     * Luar kota   → JNE REG
     */
    private function getKurir(string $kota): array
    {
        if (str_contains(strtolower($kota), 'lhokseumawe')) {
            // Dalam kota — acak antara MAXIM dan GRAB
            $kurir = collect(['MAXIM', 'GRAB'])->random();
            return [
                'kurir'   => $kurir,
                'service' => $kurir === 'MAXIM' ? 'Delivery' : 'GrabExpress Instant',
            ];
        }

        // Luar kota — JNE REG
        return [
            'kurir'   => 'JNE',
            'service' => 'REG',
        ];
    }

    public function run(): void
    {
        $customers = customer::all();
        $produks   = produk::all();

        if ($customers->isEmpty() || $produks->isEmpty()) {
            $this->command->warn('⚠️  Tidak ada customer atau produk. Jalankan CustomerSeeder terlebih dahulu.');
            return;
        }

        // Hapus order lama sebelum seed ulang
        tracking_details::query()->delete();
        trackings::query()->delete();
        payments::query()->delete();
        order_items::query()->delete();
        orders::query()->delete();

        $orderData = [
            // Order 1 — Done + Lunas + Tracking lengkap (Bandung → JNE)
            [
                'customer_idx' => 0, // Budi Santoso — Bandung
                'status'       => 'done',
                'payment'      => 'settlement',
                'items'        => [[0, 2], [1, 1]],
                'created_at'   => now()->subDays(14),
                'tracking_details' => [
                    ['deskripsi' => 'Paket diterima di gudang JNE Lhokseumawe',         'lokasi' => 'Lhokseumawe', 'days' => 13],
                    ['deskripsi' => 'Paket dalam proses sortir dan penimbangan',         'lokasi' => 'Lhokseumawe', 'days' => 12],
                    ['deskripsi' => 'Paket berangkat menuju kota tujuan',                'lokasi' => 'Medan',       'days' => 11],
                    ['deskripsi' => 'Paket tiba di hub JNE Bandung',                    'lokasi' => 'Bandung',     'days' => 10],
                    ['deskripsi' => 'Paket sedang diantar ke alamat tujuan',             'lokasi' => 'Bandung',     'days' => 9],
                    ['deskripsi' => 'Paket telah diterima oleh penerima',                'lokasi' => 'Bandung',     'days' => 8],
                ],
            ],

            // Order 2 — Shipped + Lunas + Tracking sebagian (Jakarta → JNE)
            [
                'customer_idx' => 1, // Siti Rahayu — Jakarta
                'status'       => 'shipped',
                'payment'      => 'settlement',
                'items'        => [[2, 1], [3, 2]],
                'created_at'   => now()->subDays(5),
                'tracking_details' => [
                    ['deskripsi' => 'Paket diterima di gudang JNE Lhokseumawe',         'lokasi' => 'Lhokseumawe', 'days' => 4],
                    ['deskripsi' => 'Paket berangkat menuju Jakarta',                    'lokasi' => 'Medan',       'days' => 3],
                    ['deskripsi' => 'Paket tiba di hub JNE Jakarta',                    'lokasi' => 'Jakarta',     'days' => 2],
                ],
            ],

            // Order 3 — Processing + Lunas + Belum ada resi (Surabaya → JNE)
            [
                'customer_idx' => 2, // Ahmad Fauzi — Surabaya
                'status'       => 'processing',
                'payment'      => 'settlement',
                'items'        => [[4, 2]],
                'created_at'   => now()->subDays(2),
                'tracking_details' => null,
            ],

            // Order 4 — Pending + Belum bayar (Semarang → JNE)
            [
                'customer_idx' => 3, // Dewi Lestari — Semarang
                'status'       => 'pending',
                'payment'      => 'pending',
                'items'        => [[5, 1], [6, 2]],
                'created_at'   => now()->subHours(6),
                'tracking_details' => null,
            ],

            // Order 5 — Pending + Belum bayar (Yogyakarta → JNE)
            [
                'customer_idx' => 4, // Rizky Pratama — Yogyakarta
                'status'       => 'pending',
                'payment'      => 'pending',
                'items'        => [[7, 1]],
                'created_at'   => now()->subHours(2),
                'tracking_details' => null,
            ],

            // Order 6 — Done + Lunas bulan lalu (Medan → JNE)
            [
                'customer_idx' => 5, // Nurul Hidayah — Medan
                'status'       => 'done',
                'payment'      => 'settlement',
                'items'        => [[8, 3], [9, 1]],
                'created_at'   => now()->subDays(30),
                'tracking_details' => [
                    ['deskripsi' => 'Paket diterima di gudang JNE Lhokseumawe',         'lokasi' => 'Lhokseumawe', 'days' => 29],
                    ['deskripsi' => 'Paket berangkat menuju Medan',                      'lokasi' => 'Lhokseumawe', 'days' => 28],
                    ['deskripsi' => 'Paket tiba di hub JNE Medan',                      'lokasi' => 'Medan',       'days' => 27],
                    ['deskripsi' => 'Paket telah diterima oleh penerima',                'lokasi' => 'Medan',       'days' => 26],
                ],
            ],

            // Order 7 — Cancelled (Makassar → JNE)
            [
                'customer_idx' => 6, // Hendra Wijaya — Makassar
                'status'       => 'cancelled',
                'payment'      => 'cancel',
                'items'        => [[10, 1]],
                'created_at'   => now()->subDays(7),
                'tracking_details' => null,
            ],

            // Order 8 — Processing + Lunas (Palembang → JNE)
            [
                'customer_idx' => 7, // Rina Marlina — Palembang
                'status'       => 'processing',
                'payment'      => 'settlement',
                'items'        => [[11, 2], [12, 1]],
                'created_at'   => now()->subHours(3),
                'tracking_details' => null,
            ],

            // Order 9 — Shipped + Lunas (Bogor → JNE)
            [
                'customer_idx' => 8, // Doni Kurniawan — Bogor
                'status'       => 'shipped',
                'payment'      => 'settlement',
                'items'        => [[13, 1]],
                'created_at'   => now()->subDays(3),
                'tracking_details' => [
                    ['deskripsi' => 'Paket diterima di gudang JNE Lhokseumawe',         'lokasi' => 'Lhokseumawe', 'days' => 2],
                    ['deskripsi' => 'Paket berangkat menuju Bogor',                      'lokasi' => 'Medan',       'days' => 1],
                ],
            ],

            // Order 10 — Done + Lunas (Depok → JNE)
            [
                'customer_idx' => 9, // Fitri Handayani — Depok
                'status'       => 'done',
                'payment'      => 'settlement',
                'items'        => [[14 % $produks->count(), 3], [0, 2]],
                'created_at'   => now()->subDays(10),
                'tracking_details' => [
                    ['deskripsi' => 'Paket diterima di gudang JNE Lhokseumawe',         'lokasi' => 'Lhokseumawe', 'days' => 9],
                    ['deskripsi' => 'Paket berangkat menuju Depok',                      'lokasi' => 'Jakarta',     'days' => 8],
                    ['deskripsi' => 'Paket tiba di hub JNE Depok',                      'lokasi' => 'Depok',       'days' => 7],
                    ['deskripsi' => 'Paket telah diterima oleh penerima',                'lokasi' => 'Depok',       'days' => 6],
                ],
            ],
        ];

        foreach ($orderData as $od) {
            $customer = $customers[$od['customer_idx'] % $customers->count()];

            // Tentukan kurir otomatis berdasarkan kota customer
            $kurirData = $this->getKurir($customer->kota ?? 'Jakarta');

            // Hitung total
            $subtotal      = 0;
            $itemsToCreate = [];

            foreach ($od['items'] as [$produkIdx, $qty]) {
                $p        = $produks[$produkIdx % $produks->count()];
                $harga    = (float) $p->harga;
                $sub      = $harga * $qty;
                $subtotal += $sub;

                $itemsToCreate[] = [
                    'produk_id' => $p->id,
                    'qty'       => $qty,
                    'harga'     => $harga,
                    'subtotal'  => $sub,
                ];
            }

            // Ongkir: dalam kota lebih murah
            $isLokal    = str_contains(strtolower($customer->kota ?? ''), 'lhokseumawe');
            $ongkir     = $isLokal ? rand(8, 15) * 1000 : rand(15, 55) * 1000;
            $totalHarga = $subtotal + $ongkir;

            // Buat order
            $order = orders::create([
                'customer_id'       => $customer->id,
                'total_harga'       => $totalHarga,
                'ongkir'            => $ongkir,
                'alamat_pengiriman' => $customer->alamat ?? 'Jl. Contoh No. ' . rand(1, 99),
                'kota'              => $customer->kota ?? 'Jakarta',
                'provinsi'          => $customer->provinsi ?? 'DKI Jakarta',
                'kurir'             => $kurirData['kurir'],
                'service'           => $kurirData['service'],
                'status'            => $od['status'],
                'midtrans_order_id' => 'ORDER-' . strtoupper(Str::random(8)),
                'created_at'        => $od['created_at'],
                'updated_at'        => $od['created_at'],
            ]);

            // Buat order items
            foreach ($itemsToCreate as $item) {
                order_items::create(array_merge($item, ['order_id' => $order->id]));
            }

            // Buat payment
            payments::create([
                'order_id'           => $order->id,
                'transaction_id'     => 'TXN-' . strtoupper(Str::random(12)),
                'payment_type'       => collect(['bank_transfer', 'gopay', 'qris', 'shopeepay'])->random(),
                'transaction_status' => $od['payment'],
                'fraud_status'       => 'accept',
                'gross_amount'       => $totalHarga,
                'payment_time'       => $od['payment'] === 'settlement'
                    ? $od['created_at']->copy()->addMinutes(rand(5, 60))
                    : null,
            ]);

            // Buat tracking jika ada
            if ($od['tracking_details']) {
                $lastDetail = end($od['tracking_details']);

                $tracking = trackings::create([
                    'order_id'        => $order->id,
                    'courier'         => $kurirData['kurir'],
                    'no_resi'         => strtoupper($kurirData['kurir']) . strtoupper(Str::random(10)),
                    'status_terakhir' => $lastDetail['deskripsi'],
                    'last_update'     => now()->subDays($lastDetail['days']),
                ]);

                foreach ($od['tracking_details'] as $detail) {
                    tracking_details::create([
                        'tracking_id' => $tracking->id,
                        'tanggal'     => now()->subDays($detail['days']),
                        'deskripsi'   => $detail['deskripsi'],
                        'lokasi'      => $detail['lokasi'],
                    ]);
                }
            }
        }

        $this->command->info('✅ 10 order dummy berhasil dibuat dengan kurir yang sesuai sistem.');
        $this->command->table(
            ['Kurir', 'Jumlah'],
            orders::selectRaw('kurir, COUNT(*) as total')
                ->groupBy('kurir')
                ->get()
                ->map(fn($r) => [$r->kurir, $r->total])
                ->toArray()
        );
    }
}
