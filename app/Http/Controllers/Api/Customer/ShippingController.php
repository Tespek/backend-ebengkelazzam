<?php

namespace App\Http\Controllers\Api\Customer;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\produk;
use Illuminate\Http\Request;

class ShippingController extends Controller
{
    /**
     * Data ongkir statis (Lhokseumawe sebagai titik asal)
     * Format: 'Nama Kota' => [ 'service' => 'JNE REG', 'cost' => 15000, 'etd' => '2-3' ]
     */
    private $shippingRates = [
        'banda aceh' => ['cost' => 18000, 'etd' => '1-2'],
        'medan' => ['cost' => 22000, 'etd' => '2-3'],
        'langsa' => ['cost' => 15000, 'etd' => '1-2'],
        'bireuen' => ['cost' => 12000, 'etd' => '1-1'],
        'meulaboh' => ['cost' => 25000, 'etd' => '2-4'],
        'sigli' => ['cost' => 15000, 'etd' => '1-2'],
        'takengon' => ['cost' => 20000, 'etd' => '2-3'],
        'lhoksukon' => ['cost' => 10000, 'etd' => '1-1'],
        'idi rayeuk' => ['cost' => 12000, 'etd' => '1-2'],
        'kutacane' => ['cost' => 30000, 'etd' => '3-5'],
        'blangpidie' => ['cost' => 28000, 'etd' => '3-5'],
        'calang' => ['cost' => 22000, 'etd' => '2-3'],
        'sinabang' => ['cost' => 45000, 'etd' => '5-7'],
        'jakarta' => ['cost' => 45000, 'etd' => '2-3'],
        'surabaya' => ['cost' => 55000, 'etd' => '3-5'],
        'bandung' => ['cost' => 50000, 'etd' => '2-4'],
    ];

    public function calculateCost(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.produk_id' => 'required|exists:produks,id',
            'items.*.qty' => 'required|integer|min:1',
            'destination_city' => 'required|string',
        ]);

        // Hitung total berat (masih digunakan untuk kelipatan harga jika perlu, tapi user minta harga tetap)
        $totalWeightGrams = 0;
        foreach ($request->items as $item) {
            $product = produk::find($item['produk_id']);
            if ($product) {
                $berat = $product->berat > 0 ? $product->berat : 100;
                $totalWeightGrams += ($berat * $item['qty']);
            }
        }

        // Konversi ke Kg (pembulatan ke atas)
        $weightKg = ceil($totalWeightGrams / 1000);
        if ($weightKg < 1)
            $weightKg = 1;

        $destCity = strtolower($request->destination_city);
        $options = [];

        // CEK APAKAH DI KOTA YANG SAMA (LHOKSEUMAWE)
        if (str_contains($destCity, 'lhokseumawe')) {
            // Opsi Ojek Lokal / Maxim
            $options[] = [
                'kurir' => 'MAXIM',
                'layanan' => 'Delivery',
                'deskripsi' => 'Pengiriman cepat via Kurir Maxim',
                'harga' => 8000, // Harga tetap dalam kota
                'estimasi' => '1 Jam'
            ];

            // Opsi GrabExpress
            $options[] = [
                'kurir' => 'GRAB',
                'layanan' => 'GrabExpress Instant',
                'deskripsi' => 'Kurir motor instan',
                'harga' => 15000,
                'estimasi' => '30 Menit'
            ];
        } else {
            // PENGIRIMAN LUAR KOTA (JNE)
            $foundRate = null;

            // Cari kecocokan di tabel statis
            foreach ($this->shippingRates as $city => $rate) {
                if (str_contains($destCity, $city)) {
                    $foundRate = $rate;
                    break;
                }
            }

            // Jika tidak ada di daftar, gunakan harga default (Antar Kota Aceh/Sumut)
            if (!$foundRate) {
                $foundRate = ['cost' => 30000, 'etd' => '3-5'];
            }

            // Hitung harga berdasarkan berat (Kg)
            $finalCost = $foundRate['cost'] * $weightKg;

            $options[] = [
                'kurir' => 'JNE',
                'layanan' => 'REG',
                'deskripsi' => 'Layanan Reguler JNE',
                'harga' => $finalCost,
                'estimasi' => $foundRate['etd'] . ' Hari'
            ];

            $options[] = [
                'kurir' => 'JNE',
                'layanan' => 'OKE',
                'deskripsi' => 'Layanan Ekonomis JNE',
                'harga' => $finalCost - 5000 > 5000 ? $finalCost - 5000 : $finalCost,
                'estimasi' => (intval(explode('-', $foundRate['etd'])[0]) + 2) . '-7 Hari'
            ];
        }

        return response()->json([
            'success' => true,
            'data' => [
                'origin' => 'Lhokseumawe',
                'destination' => $request->destination_city,
                'weight_grams' => $totalWeightGrams,
                'options' => $options
            ]
        ]);
    }
}
