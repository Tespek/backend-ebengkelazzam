<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\orders;
use App\Models\setting;
use App\Models\trackings;
use Illuminate\Http\Request;

class WebShippingController extends Controller
{
    /**
     * Tarif ongkir statis dari Lhokseumawe
     * Sesuai dengan ShippingController API dari sou-ki
     */
    private array $shippingRates = [
        'banda aceh'  => ['cost' => 18000, 'etd' => '1-2'],
        'medan'       => ['cost' => 22000, 'etd' => '2-3'],
        'langsa'      => ['cost' => 15000, 'etd' => '1-2'],
        'bireuen'     => ['cost' => 12000, 'etd' => '1-1'],
        'meulaboh'    => ['cost' => 25000, 'etd' => '2-4'],
        'sigli'       => ['cost' => 15000, 'etd' => '1-2'],
        'takengon'    => ['cost' => 20000, 'etd' => '2-3'],
        'lhoksukon'   => ['cost' => 10000, 'etd' => '1-1'],
        'idi rayeuk'  => ['cost' => 12000, 'etd' => '1-2'],
        'kutacane'    => ['cost' => 30000, 'etd' => '3-5'],
        'blangpidie'  => ['cost' => 28000, 'etd' => '3-5'],
        'calang'      => ['cost' => 22000, 'etd' => '2-3'],
        'sinabang'    => ['cost' => 45000, 'etd' => '5-7'],
        'jakarta'     => ['cost' => 45000, 'etd' => '2-3'],
        'surabaya'    => ['cost' => 55000, 'etd' => '3-5'],
        'bandung'     => ['cost' => 50000, 'etd' => '2-4'],
    ];

    // ── Halaman utama pengiriman ──────────────────────────────────────────────
    public function index(Request $request)
    {
        $bengkel = setting::first();

        // Order yang sudah shipped atau done (punya tracking)
        $query = orders::with(['customer', 'tracking'])
            ->whereIn('status', ['shipped', 'done', 'processing'])
            ->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('customer', fn($c) =>
                    $c->where('name', 'like', "%{$search}%")
                )->orWhere('id', $search)
                 ->orWhereHas('tracking', fn($t) =>
                    $t->where('no_resi', 'like', "%{$search}%")
                 );
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->paginate(15)->withQueryString();

        $stats = [
            'total_dikirim'   => orders::where('status', 'shipped')->count(),
            'total_selesai'   => orders::where('status', 'done')->count(),
            'belum_resi'      => orders::where('status', 'processing')
                                    ->whereDoesntHave('tracking')->count(),
            'total_tracking'  => trackings::count(),
        ];

        return view('shipping.index', compact('bengkel', 'orders', 'stats'));
    }

    // ── Kalkulator ongkir ─────────────────────────────────────────────────────
    public function calculator(Request $request)
    {
        $bengkel = setting::first();
        $result  = null;

        if ($request->isMethod('post')) {
            $request->validate([
                'kota_tujuan' => 'required|string|max:100',
                'berat_gram'  => 'required|integer|min:1',
            ]);

            $result = $this->hitungOngkir(
                $request->kota_tujuan,
                (int) $request->berat_gram
            );
        }

        return view('shipping.calculator', compact('bengkel', 'result'));
    }

    // ── Logic hitung ongkir (sama dengan API ShippingController) ─────────────
    public function hitungOngkir(string $kotaTujuan, int $beratGram): array
    {
        $weightKg = (int) ceil($beratGram / 1000);
        if ($weightKg < 1) $weightKg = 1;

        $destCity = strtolower(trim($kotaTujuan));
        $options  = [];

        if (str_contains($destCity, 'lhokseumawe')) {
            $options[] = [
                'kurir'     => 'MAXIM',
                'layanan'   => 'Delivery',
                'deskripsi' => 'Pengiriman cepat via Kurir Maxim',
                'harga'     => 8000,
                'estimasi'  => '1 Jam',
            ];
            $options[] = [
                'kurir'     => 'GRAB',
                'layanan'   => 'GrabExpress Instant',
                'deskripsi' => 'Kurir motor instan',
                'harga'     => 15000,
                'estimasi'  => '30 Menit',
            ];
        } else {
            $foundRate = null;
            foreach ($this->shippingRates as $city => $rate) {
                if (str_contains($destCity, $city)) {
                    $foundRate = $rate;
                    break;
                }
            }
            if (!$foundRate) {
                $foundRate = ['cost' => 30000, 'etd' => '3-5'];
            }

            $finalCost = $foundRate['cost'] * $weightKg;

            $options[] = [
                'kurir'     => 'JNE',
                'layanan'   => 'REG',
                'deskripsi' => 'Layanan Reguler JNE',
                'harga'     => $finalCost,
                'estimasi'  => $foundRate['etd'] . ' Hari',
            ];
            $options[] = [
                'kurir'     => 'JNE',
                'layanan'   => 'OKE',
                'deskripsi' => 'Layanan Ekonomis JNE',
                'harga'     => max($finalCost - 5000, 5000),
                'estimasi'  => (intval(explode('-', $foundRate['etd'])[0]) + 2) . '-7 Hari',
            ];
        }

        return [
            'origin'      => 'Lhokseumawe',
            'destination' => $kotaTujuan,
            'berat_gram'  => $beratGram,
            'berat_kg'    => $weightKg,
            'options'     => $options,
        ];
    }
}
