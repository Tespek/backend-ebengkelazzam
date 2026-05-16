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
     * Create order from cart items.
     * Expects: { items: [{ produk_id, qty }], alamat_pengiriman, kota, provinsi }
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
