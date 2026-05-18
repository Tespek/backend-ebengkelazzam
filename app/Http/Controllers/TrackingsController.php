<?php

namespace App\Http\Controllers;

use App\Models\trackings;
use App\Models\tracking_details;
use Illuminate\Http\Request;

class TrackingsController extends Controller
{
    /**
     * Daftar semua tracking
     */
    public function index()
    {
        $data = trackings::with(['order.customer', 'trackingDetails'])
            ->latest()
            ->paginate(20);

        return response()->json([
            'success' => true,
            'data'    => $data,
        ]);
    }

    /**
     * Detail tracking beserta history
     */
    public function show(trackings $trackings)
    {
        return response()->json([
            'success' => true,
            'data'    => $trackings->load(['order.customer', 'trackingDetails']),
        ]);
    }

    /**
     * Simpan tracking baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'order_id'        => 'required|exists:orders,id',
            'courier'         => 'required|string|max:50',
            'no_resi'         => 'required|string|max:100',
            'status_terakhir' => 'nullable|string|max:255',
        ]);

        $tracking = trackings::updateOrCreate(
            ['order_id' => $request->order_id],
            [
                'courier'         => $request->courier,
                'no_resi'         => $request->no_resi,
                'status_terakhir' => $request->status_terakhir ?? 'Paket dikirim',
                'last_update'     => now(),
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Tracking berhasil disimpan.',
            'data'    => $tracking,
        ]);
    }

    /**
     * Update status tracking
     */
    public function update(Request $request, trackings $trackings)
    {
        $request->validate([
            'status_terakhir' => 'required|string|max:255',
            'no_resi'         => 'sometimes|string|max:100',
        ]);

        $trackings->update([
            'status_terakhir' => $request->status_terakhir,
            'no_resi'         => $request->no_resi ?? $trackings->no_resi,
            'last_update'     => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Tracking berhasil diperbarui.',
            'data'    => $trackings,
        ]);
    }

    /**
     * Hapus tracking
     */
    public function destroy(trackings $trackings)
    {
        $trackings->trackingDetails()->delete();
        $trackings->delete();

        return response()->json([
            'success' => true,
            'message' => 'Tracking berhasil dihapus.',
        ]);
    }
}
