<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class payments extends Model
{
    use HasFactory;

    protected $table = 'payments';

    protected $fillable = [
        'order_id',
        'transaction_id',
        'payment_type',
        'transaction_status',
        'fraud_status',
        'gross_amount',
        'payment_time',
    ];

    protected $casts = [
        'payment_time' => 'datetime',
    ];

    public function order()
    {
        return $this->belongsTo(orders::class, 'order_id');
    }
}
