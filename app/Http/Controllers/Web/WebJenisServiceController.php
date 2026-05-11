<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\JenisService;
use App\Models\setting;
use Illuminate\Http\Request;

class WebJenisServiceController extends Controller
{
    public function index(Request $request)
    {
        $bengkel = setting::first();

        $query = JenisService::withCount('bookingDetails');

        if ($request->filled('search')) {
            $query->where('nama_service', 'like', '%' . $request->search . '%');
        }

        $services = $query->orderBy('nama_service')->paginate(20)->withQueryString();

        $stats = [
            'total'       => JenisService::count(),
            'total_dipakai' => JenisService::has('bookingDetails')->count(),
        ];

        return view('jenis-service.index', compact('bengkel', 'services', 'stats'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_service'       => 'required|string|max:100|unique:jenis_services,nama_service',
            'harga_estimasi_min' => 'required|numeric|min:0',
            'harga_estimasi_max' => 'required|numeric|min:0|gte:harga_estimasi_min',
        ], [
            'nama_service.unique'          => 'Nama service sudah ada.',
            'harga_estimasi_max.gte'       => 'Harga maksimum harus lebih besar atau sama dengan harga minimum.',
        ]);

        JenisService::create($request->only([
            'nama_service',
            'harga_estimasi_min',
            'harga_estimasi_max',
        ]));

        return back()->with('success', 'Jenis service "' . $request->nama_service . '" berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $service = JenisService::findOrFail($id);

        $request->validate([
            'nama_service'       => 'required|string|max:100|unique:jenis_services,nama_service,' . $id,
            'harga_estimasi_min' => 'required|numeric|min:0',
            'harga_estimasi_max' => 'required|numeric|min:0|gte:harga_estimasi_min',
        ], [
            'nama_service.unique'    => 'Nama service sudah ada.',
            'harga_estimasi_max.gte' => 'Harga maksimum harus lebih besar atau sama dengan harga minimum.',
        ]);

        $service->update($request->only([
            'nama_service',
            'harga_estimasi_min',
            'harga_estimasi_max',
        ]));

        return back()->with('success', 'Jenis service berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $service = JenisService::findOrFail($id);

        if ($service->bookingDetails()->count() > 0) {
            return back()->with('error', 'Jenis service tidak bisa dihapus karena sudah digunakan di ' . $service->bookingDetails()->count() . ' booking.');
        }

        $service->delete();

        return back()->with('success', 'Jenis service berhasil dihapus.');
    }
}
