<?php

namespace App\Http\Controllers;

use App\Models\tracking_details;
use App\Models\trackings;
use Illuminate\Http\Request;

class TrackingDetailsController extends Controller
{
    /**
     * Tambah detail tracking baru ke tracking tertentu
     */
    public function store(Request $request)
    {
        $request->validate([
            'tracking_id' => 'required|exists:trackings,id',
            'tanggal'     => 'required|date',
            'deskripsi'   => 'required|string|max:500',
            'lokasi'      => 'nullable|string|max:100',
        ]);

        $detail = tracking_details::create($request->only([
            'tracking_id',
            'tanggal',
            'deskripsi',
            'lokasi',
        ]));

        // Update status terakhir di parent tracking
        $tracking = trackings::find($request->tracking_id);
        if ($tracking) {
            $tracking->update([
                'status_terakhir' => $request->deskripsi,
                'last_update'     => $request->tanggal,
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail tracking berhasil ditambahkan.',
            'data'    => $detail,
        ]);
    }

    /**
     * Hapus satu detail tracking
     */
    public function destroy(tracking_details $tracking_details)
    {
        $tracking_details->delete();

        return response()->json([
            'success' => true,
            'message' => 'Detail tracking berhasil dihapus.',
        ]);
    }
}
