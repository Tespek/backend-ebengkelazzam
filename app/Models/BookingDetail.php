<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookingDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'service_id',
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function jenisService()
    {
        return $this->belongsTo(JenisService::class, 'service_id');
    }
}
