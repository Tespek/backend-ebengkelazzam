<?php

namespace App\Http\Controllers\Api\Customer;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\customer;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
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
            'tanggal' => 'required|date|after_or_equal:today',
        ]);

        $customer = customer::findOrFail($request->customer_id);

        DB::beginTransaction();
        try {
            $bookingFee = 20000;
            $midtransBookingId = 'BOOKING-' . time() . '-' . $customer->id;

            $booking = Booking::create([
                'customer_id' => $customer->id,
                'tanggal' => $request->tanggal,
                'status' => 'pending',
                'booking_fee' => $bookingFee,
                'midtrans_booking_id' => $midtransBookingId,
            ]);

            $customerDetails = [
                'first_name' => $customer->name,
                'email' => $customer->email,
                'phone' => $customer->no_hp ?? '',
            ];

            $itemDetails = [
                [
                    'id' => 'BOOKING-FEE',
                    'price' => (int) $bookingFee,
                    'quantity' => 1,
                    'name' => 'Booking Fee Service Bengkel',
                ],
            ];

            $snapToken = $this->midtransService->createSnapToken(
                $midtransBookingId,
                $bookingFee,
                $customerDetails,
                $itemDetails
            );

            $booking->update(['midtrans_snap_token' => $snapToken]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Booking berhasil dibuat',
                'data' => [
                    'booking' => $booking,
                    'snap_token' => $snapToken,
                    'midtrans_client_key' => config('midtrans.client_key'),
                ],
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat booking: ' . $e->getMessage(),
            ], 500);
        }
    }
}
