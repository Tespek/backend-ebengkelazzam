<?php

namespace App\Http\Controllers\Api\Customer;

use App\Http\Controllers\Controller;
use App\Models\JenisService;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    /**
     * List all available services.
     */
    public function index()
    {
        $services = JenisService::all();

        return response()->json([
            'success' => true,
            'data' => $services,
        ]);
    }

    /**
     * Get a single service by ID.
     */
    public function show($id)
    {
        $service = JenisService::find($id);

        if (!$service) {
            return response()->json([
                'success' => false,
                'message' => 'Layanan servis tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $service,
        ]);
    }
}
