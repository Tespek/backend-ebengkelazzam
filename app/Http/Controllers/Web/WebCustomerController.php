<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\customer;
use App\Models\setting;
use Illuminate\Http\Request;

class WebCustomerController extends Controller
{
    public function index(Request $request)
    {
        $bengkel = setting::first();

        $query = customer::withCount(['bookings', 'orders'])->latest();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name',  'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%')
                  ->orWhere('no_hp', 'like', '%' . $request->search . '%');
            });
        }

        $customers = $query->paginate(15)->withQueryString();

        $stats = [
            'total'        => customer::count(),
            'baru_bulan'   => customer::whereMonth('created_at', now()->month)->count(),
        ];

        return view('customers.index', compact('bengkel', 'customers', 'stats'));
    }

    public function show($id)
    {
        $bengkel  = setting::first();
        $customer = customer::with([
            'bookings.bookingDetails.jenisService',
            'orders.payment',
        ])->findOrFail($id);

        return view('customers.show', compact('bengkel', 'customer'));
    }
}
