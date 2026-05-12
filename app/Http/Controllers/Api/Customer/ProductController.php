<?php

namespace App\Http\Controllers\Api\Customer;

use App\Http\Controllers\Controller;
use App\Models\produk;
use App\Models\kategori_produk;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * List all products with their categories.
     * Supports optional filtering by category via ?kategori_id=X
     */
    public function index(Request $request)
    {
        $query = produk::with('kategori');

        if ($request->has('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        if ($request->has('search')) {
            $query->where('nama_produk', 'like', '%' . $request->search . '%');
        }

        $products = $query->where('stok', '>', 0)->get();

        // Build full image URL for each product
        $products->transform(function ($product) {
            if ($product->gambar) {
                $product->gambar_url = asset('storage/' . $product->gambar);
            } else {
                $product->gambar_url = null;
            }
            return $product;
        });

        return response()->json([
            'success' => true,
            'data' => $products,
        ]);
    }

    /**
     * Get a single product by ID.
     */
    public function show($id)
    {
        $product = produk::with('kategori')->find($id);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak ditemukan',
            ], 404);
        }

        if ($product->gambar) {
            $product->gambar_url = asset('storage/' . $product->gambar);
        } else {
            $product->gambar_url = null;
        }

        return response()->json([
            'success' => true,
            'data' => $product,
        ]);
    }

    /**
     * List all product categories.
     */
    public function categories()
    {
        $categories = kategori_produk::withCount('produks')->get();

        return response()->json([
            'success' => true,
            'data' => $categories,
        ]);
    }
}
