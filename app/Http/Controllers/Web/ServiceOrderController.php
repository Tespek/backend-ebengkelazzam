<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingDetail;
use App\Models\customer;
use App\Models\JenisService;
use App\Models\setting;
use Illuminate\Http\Request;

class ServiceOrderController extends Controller
{
    public function index(Request $request)
    {
        $bengkel = setting::first();

        $query = Booking::with('customer')
            ->latest();

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Search
        if ($request->filled('search')) {
            $query->whereHas('customer', fn($q) =>
                $q->where('name', 'like', '%' . $request->search . '%')
            );
        }

        $bookings = $query->paginate(15)->withQueryString();

        $stats = [
            'total'       => Booking::count(),
            'pending'     => Booking::where('status', 'pending')->count(),
            'on_progress' => Booking::where('status', 'on_progress')->count(),
            'done'        => Booking::where('status', 'done')->count(),
        ];

        return view('service-orders.index', compact('bengkel', 'bookings', 'stats'));
    }

    public function create()
    {
        $bengkel    = setting::first();
        $customers  = customer::orderBy('name')->get();
        $services   = JenisService::orderBy('nama_service')->get();

        return view('service-orders.create', compact('bengkel', 'customers', 'services'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'tanggal'     => 'required|date',
            'services'    => 'required|array|min:1',
            'services.*'  => 'exists:jenis_services,id',
        ]);

        $booking = Booking::create([
            'customer_id' => $request->customer_id,
            'tanggal'     => $request->tanggal,
            'status'      => 'pending',
            'booking_fee' => 20000,
        ]);

        foreach ($request->services as $serviceId) {
            BookingDetail::create([
                'booking_id' => $booking->id,
                'service_id' => $serviceId,
            ]);
        }

        return redirect()->route('service-orders.index')
            ->with('success', 'Service order berhasil dibuat.');
    }

    public function show($id)
    {
        $bengkel = setting::first();
        $booking = Booking::with(['customer', 'bookingDetails.jenisService'])->findOrFail($id);

        return view('service-orders.show', compact('bengkel', 'booking'));
    }

    public function update(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);

        $request->validate([
            'status'              => 'required|in:pending,on_progress,done',
            'total_biaya_service' => 'nullable|numeric|min:0',
        ]);

        $booking->update([
            'status'              => $request->status,
            'total_biaya_service' => $request->total_biaya_service,
        ]);

        return back()->with('success', 'Status berhasil diperbarui.');
    }
}
