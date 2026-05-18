<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\customer;
use App\Models\order_items;
use App\Models\orders;
use App\Models\produk;
use App\Models\setting;
use App\Models\trackings;
use App\Models\tracking_details;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class WebOrdersController extends Controller
{
    // ── List semua order ──────────────────────────────────────────────────────
    public function index(Request $request)
    {
        $bengkel = setting::first();

        $query = orders::with(['customer', 'payment', 'tracking'])->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('customer', fn($c) =>
                    $c->where('name', 'like', "%{$search}%")
                )->orWhere('id', $search);
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->paginate(15)->withQueryString();

        $stats = [
            'total'      => orders::count(),
            'pending'    => orders::where('status', 'pending')->count(),
            'processing' => orders::where('status', 'processing')->count(),
            'shipped'    => orders::where('status', 'shipped')->count(),
            'done'       => orders::where('status', 'done')->count(),
            'cancelled'  => orders::where('status', 'cancelled')->count(),
        ];

        return view('orders.index', compact('bengkel', 'orders', 'stats'));
    }

    // ── Detail order ──────────────────────────────────────────────────────────
    public function show($id)
    {
        $bengkel = setting::first();
        $order   = orders::with([
            'customer',
            'payment',
            'orderItems.produk',
            'shipping',
            'tracking.trackingDetails',
        ])->findOrFail($id);

        return view('orders.show', compact('bengkel', 'order'));
    }

    // ── Update status order ───────────────────────────────────────────────────
    public function updateStatus(Request $request, $id)
    {
        $order = orders::findOrFail($id);

        $request->validate([
            'status' => 'required|in:pending,processing,shipped,done,cancelled',
        ]);

        $order->update(['status' => $request->status]);

        return back()->with('success', 'Status order #' . $id . ' berhasil diubah ke "' . ucfirst($request->status) . '".');
    }

    // ── Input / update nomor resi ─────────────────────────────────────────────
    public function inputResi(Request $request, $id)
    {
        $order = orders::findOrFail($id);

        $request->validate([
            'courier'  => 'required|string|in:JNE,MAXIM,GRAB',
            'no_resi'  => 'required|string|max:100',
            'catatan'  => 'nullable|string|max:255',
        ]);

        // Tentukan layanan otomatis berdasarkan kurir
        $serviceMap = [
            'JNE'   => 'REG',
            'MAXIM' => 'Delivery',
            'GRAB'  => 'GrabExpress Instant',
        ];
        $service = $serviceMap[$request->courier] ?? 'REG';

        // Simpan / update tracking
        $tracking = trackings::updateOrCreate(
            ['order_id' => $order->id],
            [
                'courier'         => $request->courier,
                'no_resi'         => $request->no_resi,
                'status_terakhir' => 'Paket dikirim',
                'last_update'     => now(),
            ]
        );

        // Tambah detail tracking pertama
        tracking_details::create([
            'tracking_id' => $tracking->id,
            'tanggal'     => now(),
            'deskripsi'   => $request->catatan
                ?: 'Paket telah dikirim dengan ' . $request->courier . '. No Resi: ' . $request->no_resi,
            'lokasi'      => $order->kota,
        ]);

        // Update kurir & service di tabel orders
        $order->update([
            'kurir'   => $request->courier,
            'service' => $service,
        ]);

        // Auto update status order ke shipped jika masih processing
        if ($order->status === 'processing') {
            $order->update(['status' => 'shipped']);
        }

        return back()->with('success', 'Nomor resi berhasil disimpan. Status order diperbarui ke Shipped.');
    }

    // ── Tambah update tracking manual ────────────────────────────────────────
    public function addTracking(Request $request, $id)
    {
        $order    = orders::findOrFail($id);
        $tracking = trackings::where('order_id', $id)->firstOrFail();

        $request->validate([
            'deskripsi' => 'required|string|max:500',
            'lokasi'    => 'nullable|string|max:100',
            'tanggal'   => 'required|date',
        ]);

        tracking_details::create([
            'tracking_id' => $tracking->id,
            'tanggal'     => $request->tanggal,
            'deskripsi'   => $request->deskripsi,
            'lokasi'      => $request->lokasi,
        ]);

        // Update status terakhir di tracking
        $tracking->update([
            'status_terakhir' => $request->deskripsi,
            'last_update'     => $request->tanggal,
        ]);

        return back()->with('success', 'Update tracking berhasil ditambahkan.');
    }
}
