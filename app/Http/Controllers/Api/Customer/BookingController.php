<?php

namespace App\Http\Controllers\Api\Customer;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingDetail;
use App\Models\JenisService;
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

    /**
     * Create booking with selected services.
     * Expects: { service_ids: [1,3,5], tanggal: "2026-05-15", jenis_motor: "Honda Vario", catatan: "..." }
     */
    public function store(Request $request)
    {
        $request->validate([
            'service_ids' => 'required|array|min:1',
            'service_ids.*' => 'exists:jenis_services,id',
            'tanggal' => 'required|date|after_or_equal:today',
            'jenis_motor' => 'nullable|string|max:100',
            'catatan' => 'nullable|string|max:500',
        ]);

        $customer = $request->user();

        DB::beginTransaction();
        try {
            $bookingFee = 20000; // Fixed booking fee
            $midtransBookingId = 'BOOKING-' . time() . '-' . $customer->id;

            $booking = Booking::create([
                'customer_id' => $customer->id,
                'tanggal' => $request->tanggal,
                'status' => 'pending',
                'booking_fee' => $bookingFee,
                'midtrans_booking_id' => $midtransBookingId,
            ]);

            // Create booking details for each selected service
            $itemDetails = [];
            foreach ($request->service_ids as $serviceId) {
                BookingDetail::create([
                    'booking_id' => $booking->id,
                    'service_id' => $serviceId,
                ]);

                $service = JenisService::find($serviceId);
                if ($service) {
                    $itemDetails[] = [
                        'id' => 'SVC-' . $service->id,
                        'price' => 0, // Service price determined after inspection
                        'quantity' => 1,
                        'name' => substr('Servis: ' . $service->nama_service, 0, 50),
                    ];
                }
            }

            // Booking fee as the payable item
            $itemDetails[] = [
                'id' => 'BOOKING-FEE',
                'price' => (int) $bookingFee,
                'quantity' => 1,
                'name' => 'Booking Fee Service Bengkel',
            ];

            $customerDetails = [
                'first_name' => $customer->name,
                'email' => $customer->email,
                'phone' => $customer->no_hp ?? '',
            ];

            $snapToken = $this->midtransService->createSnapToken(
                $midtransBookingId,
                (int) $bookingFee,
                $customerDetails,
                $itemDetails
            );

            $booking->update(['midtrans_snap_token' => $snapToken]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Booking berhasil dibuat',
                'data' => [
                    'booking' => $booking->load('bookingDetails.jenisService'),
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
