<?php

namespace App\Http\Controllers\Api\Customer;

use App\Http\Controllers\Controller;
use App\Models\carts;
use App\Models\cart_items;
use App\Models\produk;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * Get the authenticated customer's cart with items.
     */
    public function index(Request $request)
    {
        $customer = $request->user();
        $cart = carts::with(['items.produk'])
            ->firstOrCreate(['customer_id' => $customer->id]);

        $items = $cart->items->map(function ($item) {
            return [
                'id' => $item->id,
                'produk_id' => $item->produk_id,
                'nama_produk' => $item->produk->nama_produk ?? '',
                'harga' => $item->harga,
                'qty' => $item->qty,
                'subtotal' => $item->harga * $item->qty,
                'gambar_url' => $item->produk && $item->produk->gambar
                    ? asset('storage/' . $item->produk->gambar)
                    : null,
                'stok' => $item->produk->stok ?? 0,
            ];
        });

        return response()->json([
            'success' => true,
            'data' => [
                'cart_id' => $cart->id,
                'items' => $items,
                'total' => $items->sum('subtotal'),
            ],
        ]);
    }

    /**
     * Add a product to the cart.
     */
    public function store(Request $request)
    {
        $request->validate([
            'produk_id' => 'required|exists:produks,id',
            'qty' => 'required|integer|min:1',
        ]);

        $customer = $request->user();
        $cart = carts::firstOrCreate(['customer_id' => $customer->id]);
        $product = produk::findOrFail($request->produk_id);

        // Check stock
        if ($product->stok < $request->qty) {
            return response()->json([
                'success' => false,
                'message' => 'Stok tidak mencukupi. Stok tersedia: ' . $product->stok,
            ], 422);
        }

        // Check if product already in cart
        $existingItem = $cart->items()->where('produk_id', $request->produk_id)->first();

        if ($existingItem) {
            $newQty = $existingItem->qty + $request->qty;
            if ($newQty > $product->stok) {
                return response()->json([
                    'success' => false,
                    'message' => 'Total qty melebihi stok. Stok tersedia: ' . $product->stok,
                ], 422);
            }
            $existingItem->update(['qty' => $newQty]);
        } else {
            $cart->items()->create([
                'produk_id' => $request->produk_id,
                'qty' => $request->qty,
                'harga' => $product->harga,
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil ditambahkan ke keranjang',
        ], 201);
    }

    /**
     * Update cart item quantity.
     */
    public function update(Request $request, $itemId)
    {
        $request->validate([
            'qty' => 'required|integer|min:1',
        ]);

        $customer = $request->user();
        $cart = carts::where('customer_id', $customer->id)->first();

        if (!$cart) {
            return response()->json(['success' => false, 'message' => 'Keranjang tidak ditemukan'], 404);
        }

        $item = $cart->items()->find($itemId);
        if (!$item) {
            return response()->json(['success' => false, 'message' => 'Item tidak ditemukan'], 404);
        }

        // Check stock
        $product = produk::find($item->produk_id);
        if ($product && $request->qty > $product->stok) {
            return response()->json([
                'success' => false,
                'message' => 'Stok tidak mencukupi. Stok tersedia: ' . $product->stok,
            ], 422);
        }

        $item->update(['qty' => $request->qty]);

        return response()->json([
            'success' => true,
            'message' => 'Qty berhasil diupdate',
        ]);
    }

    /**
     * Remove an item from the cart.
     */
    public function destroy(Request $request, $itemId)
    {
        $customer = $request->user();
        $cart = carts::where('customer_id', $customer->id)->first();

        if (!$cart) {
            return response()->json(['success' => false, 'message' => 'Keranjang tidak ditemukan'], 404);
        }

        $item = $cart->items()->find($itemId);
        if (!$item) {
            return response()->json(['success' => false, 'message' => 'Item tidak ditemukan'], 404);
        }

        $item->delete();

        return response()->json([
            'success' => true,
            'message' => 'Item berhasil dihapus dari keranjang',
        ]);
    }
}
