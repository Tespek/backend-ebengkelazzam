<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class cart_items extends Model
{
    use HasFactory;

    protected $fillable = [
        'cart_id',
        'produk_id',
        'qty',
        'harga',
    ];

    public function cart()
    {
        return $this->belongsTo(carts::class, 'cart_id');
    }

    public function produk()
    {
        return $this->belongsTo(produk::class, 'produk_id');
    }
}
