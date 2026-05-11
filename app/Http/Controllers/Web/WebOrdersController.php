<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\orders;
use App\Models\setting;
use Illuminate\Http\Request;

class WebOrdersController extends Controller
{
    public function index(Request $request)
    {
        $bengkel = setting::first();

        $query = orders::with(['customer', 'payment'])->latest();

        if ($request->filled('search')) {
            $query->whereHas('customer', fn($q) =>
                $q->where('name', 'like', '%' . $request->search . '%')
            )->orWhere('id', 'like', '%' . $request->search . '%');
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
        ];

        return view('orders.index', compact('bengkel', 'orders', 'stats'));
    }

    public function show($id)
    {
        $bengkel = setting::first();
        $order   = orders::with(['customer', 'payment', 'orderItems.produk'])->findOrFail($id);

        return view('orders.show', compact('bengkel', 'order'));
    }
}
