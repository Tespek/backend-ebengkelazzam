<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class kategori_produk extends Model
{
    use HasFactory;

    protected $table = 'kategori_produks';
    protected $fillable = ['nama_kategori'];

    public function produks()
    {
        return $this->hasMany(produk::class, 'kategori_id');
    }
}
