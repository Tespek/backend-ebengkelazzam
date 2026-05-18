<?php

namespace App\Http\Controllers\Api\Customer;

use App\Http\Controllers\Controller;
use App\Models\orders;
use App\Models\order_items;
use App\Models\produk;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    protected $midtransService;

    public function __construct(MidtransService $midtransService)
    {
        $this->midtransService = $midtransService;
    }

    /**
     * GET /api/customer/orders
     * Daftar semua order milik customer yang login
     */
    public function index(Request $request)
    {
        $customer = $request->user();

        $orderList = orders::with(['orderItems.produk', 'payment', 'tracking'])
            ->where('customer_id', $customer->id)
            ->latest()
            ->get()
            ->map(function ($order) {
                return [
                    'id'                 => $order->id,
                    'midtrans_order_id'  => $order->midtrans_order_id,
                    'status'             => $order->status,
                    'total_harga'        => $order->total_harga,
                    'ongkir'             => $order->ongkir,
                    'kurir'              => $order->kurir,
                    'service'            => $order->service,
                    'kota'               => $order->kota,
                    'provinsi'           => $order->provinsi,
                    'payment_status'     => $order->payment?->transaction_status ?? 'pending',
                    'no_resi'            => $order->tracking?->no_resi,
                    'tracking_status'    => $order->tracking?->status_terakhir,
                    'jumlah_item'        => $order->orderItems->count(),
                    'created_at'         => $order->created_at->format('Y-m-d H:i:s'),
                ];
            });

        return response()->json([
            'success' => true,
            'data'    => $orderList,
        ]);
    }

    /**
     * GET /api/customer/orders/{id}
     * Detail satu order milik customer yang login
     */
    public function show(Request $request, $id)
    {
        $customer = $request->user();

        $order = orders::with([
            'orderItems.produk',
            'payment',
            'tracking.trackingDetails',
        ])->where('customer_id', $customer->id)->find($id);

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Order tidak ditemukan.',
            ], 404);
        }

        $items = $order->orderItems->map(function ($item) {
            return [
                'produk_id'   => $item->produk_id,
                'nama_produk' => $item->produk->nama_produk ?? '-',
                'gambar_url'  => $item->produk?->gambar ? asset('storage/' . $item->produk->gambar) : null,
                'qty'         => $item->qty,
                'harga'       => $item->harga,
                'subtotal'    => $item->subtotal,
            ];
        });

        $tracking = null;
        if ($order->tracking) {
            $tracking = [
                'courier'         => $order->tracking->courier,
                'no_resi'         => $order->tracking->no_resi,
                'status_terakhir' => $order->tracking->status_terakhir,
                'last_update'     => $order->tracking->last_update?->format('Y-m-d H:i:s'),
                'history'         => $order->tracking->trackingDetails->map(fn($d) => [
                    'tanggal'   => $d->tanggal->format('Y-m-d H:i:s'),
                    'deskripsi' => $d->deskripsi,
                    'lokasi'    => $d->lokasi,
                ]),
            ];
        }

        return response()->json([
            'success' => true,
            'data'    => [
                'id'                 => $order->id,
                'midtrans_order_id'  => $order->midtrans_order_id,
                'snap_token'         => $order->midtrans_snap_token,
                'status'             => $order->status,
                'total_harga'        => $order->total_harga,
                'ongkir'             => $order->ongkir,
                'kurir'              => $order->kurir,
                'service'            => $order->service,
                'alamat_pengiriman'  => $order->alamat_pengiriman,
                'kota'               => $order->kota,
                'provinsi'           => $order->provinsi,
                'payment'            => $order->payment ? [
                    'status'       => $order->payment->transaction_status,
                    'payment_type' => $order->payment->payment_type,
                    'gross_amount' => $order->payment->gross_amount,
                    'payment_time' => $order->payment->payment_time?->format('Y-m-d H:i:s'),
                ] : null,
                'items'    => $items,
                'tracking' => $tracking,
                'created_at' => $order->created_at->format('Y-m-d H:i:s'),
            ],
        ]);
    }

    /**
     * POST /api/customer/orders
     * Buat order baru dari item yang dikirim
     */
    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.produk_id' => 'required|exists:produks,id',
            'items.*.qty' => 'required|integer|min:1',
            'alamat_pengiriman' => 'required|string',
            'kota' => 'required|string',
            'provinsi' => 'required|string',
            'ongkir' => 'nullable|numeric|min:0',
        ]);

        $customer = $request->user();

        DB::beginTransaction();
        try {
            // Calculate total from actual product prices
            $totalHarga = 0;
            $itemDetails = [];
            $orderItemsData = [];

            foreach ($request->items as $item) {
                $product = produk::findOrFail($item['produk_id']);

                // Check stock
                if ($product->stok < $item['qty']) {
                    DB::rollBack();
                    return response()->json([
                        'success' => false,
                        'message' => "Stok {$product->nama_produk} tidak mencukupi. Tersedia: {$product->stok}",
                    ], 422);
                }

                $subtotal = $product->harga * $item['qty'];
                $totalHarga += $subtotal;

                $orderItemsData[] = [
                    'produk_id' => $product->id,
                    'qty' => $item['qty'],
                    'harga' => $product->harga,
                    'subtotal' => $subtotal,
                ];

                $itemDetails[] = [
                    'id' => 'PROD-' . $product->id,
                    'price' => (int) $product->harga,
                    'quantity' => $item['qty'],
                    'name' => substr($product->nama_produk, 0, 50),
                ];

                // Reduce stock
                $product->decrement('stok', $item['qty']);
            }

            $ongkir = $request->ongkir ?? 0;
            $grandTotal = $totalHarga + $ongkir;

            $midtransOrderId = 'ORDER-' . time() . '-' . $customer->id;

            $order = orders::create([
                'customer_id' => $customer->id,
                'total_harga' => $grandTotal, // Menyimpan total termasuk ongkir
                'ongkir' => $ongkir,
                'alamat_pengiriman' => $request->alamat_pengiriman,
                'kota' => $request->kota,
                'provinsi' => $request->provinsi,
                'status' => 'pending',
                'midtrans_order_id' => $midtransOrderId,
            ]);

            // Create order items
            foreach ($orderItemsData as $itemData) {
                $order->orderItems()->create($itemData);
            }

            // Generate Midtrans snap token
            $customerDetails = [
                'first_name' => $customer->name,
                'email' => $customer->email,
                'phone' => $customer->no_hp ?? '',
            ];

            // Tambahkan ongkir sebagai item di Midtrans jika ada
            if ($ongkir > 0) {
                $itemDetails[] = [
                    'id' => 'SHIPPING',
                    'price' => (int) $ongkir,
                    'quantity' => 1,
                    'name' => 'Ongkos Kirim',
                ];
            }

            $snapToken = $this->midtransService->createSnapToken(
                $midtransOrderId,
                (int) $grandTotal,
                $customerDetails,
                $itemDetails
            );

            $order->update(['midtrans_snap_token' => $snapToken]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Order berhasil dibuat',
                'data' => [
                    'order' => $order->load('orderItems'),
                    'snap_token' => $snapToken,
                    'midtrans_client_key' => config('midtrans.client_key'),
                ],
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat order: ' . $e->getMessage(),
            ], 500);
        }
    }
}
