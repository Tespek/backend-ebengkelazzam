<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class orders extends Model
{
    use HasFactory;

    protected $table = 'orders';

    protected $fillable = [
        'customer_id',
        'total_harga',
        'ongkir',
        'alamat_pengiriman',
        'kota',
        'provinsi',
        'kurir',
        'service',
        'status',
        'midtrans_order_id',
        'midtrans_snap_token',
    ];

    public function customer()
    {
        return $this->belongsTo(customer::class);
    }

    public function payment()
    {
        return $this->hasOne(payments::class, 'order_id');
    }

    public function orderItems()
    {
        return $this->hasMany(order_items::class, 'order_id');
    }

    public function shipping()
    {
        return $this->hasOne(shippings::class, 'order_id');
    }

    public function tracking()
    {
        return $this->hasOne(trackings::class, 'order_id');
    }
}
