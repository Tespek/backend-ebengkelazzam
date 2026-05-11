<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class produk extends Model
{
    use HasFactory;

    protected $table = 'produks';
    protected $fillable = [
        'nama_produk',
        'kategori_id',
        'harga',
        'stok',
        'berat',
        'deskripsi',
        'gambar'
    ];

    public function kategori()
    {
        return $this->belongsTo(kategori_produk::class, 'kategori_id');
    }
}
