<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class shippings extends Model
{
    use HasFactory;

    protected $table = 'shippings';

    protected $fillable = [
        'order_id',
        'courier',
        'service',
        'cost',
        'etd',
    ];

    public function order()
    {
        return $this->belongsTo(orders::class, 'order_id');
    }
}
