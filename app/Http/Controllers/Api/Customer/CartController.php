<?php

namespace App\Http\Controllers\Api\Customer;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\produk;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // Keeping it minimal as per user's instruction.
    public function index($customerId)
    {
        return response()->json(['success' => true, 'message' => 'Not implemented yet']);
    }
}
