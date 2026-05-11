<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JenisService extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_service',
        'harga_estimasi_min',
        'harga_estimasi_max',
    ];

    public function bookingDetails()
    {
        return $this->hasMany(BookingDetail::class, 'service_id');
    }
}
