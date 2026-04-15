<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailProduk extends Model
{
    protected $fillable = [
        'produk_id',
        'deskripsi_panjang',
        'catatan',
        'ulasan_pembeli',
    ];

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'produk_id');
    }
}