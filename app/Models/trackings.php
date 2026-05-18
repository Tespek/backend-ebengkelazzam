<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class trackings extends Model
{
    use HasFactory;

    protected $table = 'trackings';

    protected $fillable = [
        'order_id',
        'courier',
        'no_resi',
        'status_terakhir',
        'last_update',
    ];

    protected $casts = [
        'last_update' => 'datetime',
    ];

    public function order()
    {
        return $this->belongsTo(orders::class, 'order_id');
    }

    public function trackingDetails()
    {
        return $this->hasMany(tracking_details::class, 'tracking_id')->orderByDesc('tanggal');
    }
}
