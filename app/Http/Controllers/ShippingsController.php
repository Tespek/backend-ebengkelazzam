<?php

namespace App\Http\Controllers;

use App\Models\shippings;
use App\Models\orders;
use Illuminate\Http\Request;

class ShippingsController extends Controller
{
    /**
     * Daftar semua data shipping (dipakai API jika dibutuhkan)
     */
    public function index()
    {
        $data = shippings::with('order.customer')->latest()->paginate(20);

        return response()->json([
            'success' => true,
            'data'    => $data,
        ]);
    }

    /**
     * Simpan data shipping baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'courier'  => 'required|string|max:50',
            'service'  => 'required|string|max:50',
            'cost'     => 'required|numeric|min:0',
            'etd'      => 'nullable|string|max:20',
        ]);

        $shipping = shippings::updateOrCreate(
            ['order_id' => $request->order_id],
            $request->only(['courier', 'service', 'cost', 'etd'])
        );

        return response()->json([
            'success' => true,
            'message' => 'Data shipping berhasil disimpan.',
            'data'    => $shipping,
        ]);
    }

    /**
     * Detail shipping berdasarkan order
     */
    public function show(shippings $shippings)
    {
        return response()->json([
            'success' => true,
            'data'    => $shippings->load('order.customer'),
        ]);
    }

    /**
     * Update data shipping
     */
    public function update(Request $request, shippings $shippings)
    {
        $request->validate([
            'courier' => 'sometimes|string|max:50',
            'service' => 'sometimes|string|max:50',
            'cost'    => 'sometimes|numeric|min:0',
            'etd'     => 'nullable|string|max:20',
        ]);

        $shippings->update($request->only(['courier', 'service', 'cost', 'etd']));

        return response()->json([
            'success' => true,
            'message' => 'Data shipping berhasil diperbarui.',
            'data'    => $shippings,
        ]);
    }

    /**
     * Hapus data shipping
     */
    public function destroy(shippings $shippings)
    {
        $shippings->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data shipping berhasil dihapus.',
        ]);
    }
}
