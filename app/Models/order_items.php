<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class order_items extends Model
{
    use HasFactory;

    protected $table = 'order_items';

    protected $fillable = [
        'order_id',
        'produk_id',
        'qty',
        'harga',
        'subtotal',
    ];

    public function order()
    {
        return $this->belongsTo(orders::class, 'order_id');
    }

    public function produk()
    {
        return $this->belongsTo(produk::class, 'produk_id');
    }
}
