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

    // ── GET /api/customer/bookings ────────────────────────────────────────────
    public function index(Request $request)
    {
        $customer = $request->user();

        $bookings = Booking::with('bookingDetails.jenisService')
            ->where('customer_id', $customer->id)
            ->latest()
            ->get()
            ->map(function ($booking) {
                return [
                    'id'                  => $booking->id,
                    'tanggal'             => $booking->tanggal,
                    'status'              => $booking->status,
                    'booking_fee'         => $booking->booking_fee,
                    'total_biaya_service' => $booking->total_biaya_service,
                    'midtrans_booking_id' => $booking->midtrans_booking_id,
                    'snap_token'          => $booking->midtrans_snap_token,
                    'services'            => $booking->bookingDetails->map(fn($d) => [
                        'id'           => $d->jenisService?->id,
                        'nama_service' => $d->jenisService?->nama_service,
                        'harga_min'    => $d->jenisService?->harga_estimasi_min,
                        'harga_max'    => $d->jenisService?->harga_estimasi_max,
                    ]),
                    'created_at' => $booking->created_at->format('Y-m-d H:i:s'),
                ];
            });

        return response()->json([
            'success' => true,
            'data'    => $bookings,
        ]);
    }

    // ── GET /api/customer/bookings/{id} ───────────────────────────────────────
    public function show(Request $request, $id)
    {
        $customer = $request->user();

        $booking = Booking::with('bookingDetails.jenisService')
            ->where('customer_id', $customer->id)
            ->find($id);

        if (!$booking) {
            return response()->json([
                'success' => false,
                'message' => 'Booking tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => [
                'id'                  => $booking->id,
                'tanggal'             => $booking->tanggal,
                'status'              => $booking->status,
                'booking_fee'         => $booking->booking_fee,
                'total_biaya_service' => $booking->total_biaya_service,
                'midtrans_booking_id' => $booking->midtrans_booking_id,
                'snap_token'          => $booking->midtrans_snap_token,
                'midtrans_client_key' => config('midtrans.client_key'),
                'services'            => $booking->bookingDetails->map(fn($d) => [
                    'id'           => $d->jenisService?->id,
                    'nama_service' => $d->jenisService?->nama_service,
                    'harga_min'    => $d->jenisService?->harga_estimasi_min,
                    'harga_max'    => $d->jenisService?->harga_estimasi_max,
                ]),
                'created_at' => $booking->created_at->format('Y-m-d H:i:s'),
            ],
        ]);
    }

    // ── POST /api/customer/bookings ───────────────────────────────────────────
    public function store(Request $request)
    {
        $request->validate([
            'service_ids'   => 'required|array|min:1',
            'service_ids.*' => 'exists:jenis_services,id',
            'tanggal'       => 'required|date|after_or_equal:today',
            'jenis_motor'   => 'nullable|string|max:100',
            'catatan'       => 'nullable|string|max:500',
        ]);

        $customer = $request->user();

        DB::beginTransaction();
        try {
            $bookingFee        = 20000;
            $midtransBookingId = 'BOOKING-' . time() . '-' . $customer->id;

            $booking = Booking::create([
                'customer_id'         => $customer->id,
                'tanggal'             => $request->tanggal,
                'status'              => 'pending',
                'booking_fee'         => $bookingFee,
                'midtrans_booking_id' => $midtransBookingId,
            ]);

            $itemDetails = [];
            foreach ($request->service_ids as $serviceId) {
                BookingDetail::create([
                    'booking_id' => $booking->id,
                    'service_id' => $serviceId,
                ]);

                $service = JenisService::find($serviceId);
                if ($service) {
                    $itemDetails[] = [
                        'id'       => 'SVC-' . $service->id,
                        'price'    => 0,
                        'quantity' => 1,
                        'name'     => substr('Servis: ' . $service->nama_service, 0, 50),
                    ];
                }
            }

            $itemDetails[] = [
                'id'       => 'BOOKING-FEE',
                'price'    => (int) $bookingFee,
                'quantity' => 1,
                'name'     => 'Booking Fee Service Bengkel',
            ];

            $customerDetails = [
                'first_name' => $customer->name,
                'email'      => $customer->email,
                'phone'      => $customer->no_hp ?? '',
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
                'data'    => [
                    'booking'            => $booking->load('bookingDetails.jenisService'),
                    'snap_token'         => $snapToken,
                    'midtrans_client_key'=> config('midtrans.client_key'),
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
