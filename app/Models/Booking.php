<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'tanggal',
        'status',
        'booking_fee',
        'total_biaya_service',
        'midtrans_booking_id',
        'midtrans_snap_token',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function bookingDetails()
    {
        return $this->hasMany(BookingDetail::class);
    }

    public function jenisServices()
    {
        return $this->belongsToMany(JenisService::class, 'booking_details', 'booking_id', 'service_id');
    }
}
