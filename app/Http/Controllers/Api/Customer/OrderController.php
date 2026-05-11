<?php

namespace App\Http\Controllers\Api\Customer;

use App\Http\Controllers\Controller;
use App\Models\orders;
use App\Models\customer;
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

    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'total_harga' => 'required|numeric',
        ]);

        $customer = customer::findOrFail($request->customer_id);

        DB::beginTransaction();
        try {
            $midtransOrderId = 'ORDER-' . time() . '-' . $customer->id;

            $order = orders::create([
                'customer_id' => $customer->id,
                'total_harga' => $request->total_harga,
                'status' => 'pending',
                'midtrans_order_id' => $midtransOrderId,
            ]);

            $customerDetails = [
                'first_name' => $customer->name,
                'email' => $customer->email,
                'phone' => $customer->no_hp ?? '',
            ];

            $snapToken = $this->midtransService->createSnapToken(
                $midtransOrderId,
                $request->total_harga,
                $customerDetails
            );

            $order->update(['midtrans_snap_token' => $snapToken]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Order berhasil dibuat',
                'data' => [
                    'order' => $order,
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
