<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class tracking_details extends Model
{
    use HasFactory;

    protected $table = 'tracking_details';

    protected $fillable = [
        'tracking_id',
        'tanggal',
        'deskripsi',
        'lokasi',
    ];

    protected $casts = [
        'tanggal' => 'datetime',
    ];

    public function tracking()
    {
        return $this->belongsTo(trackings::class, 'tracking_id');
    }
}
