<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Produk extends Model
{
    use HasFactory;

    protected $fillable = [
        'toko_id',
        'kategori_id',
        'nama',
        'slug',
        'deskripsi',
        'harga',
        'stok',
        'status',
        'gambar',
    ];

    // Auto-generate slug dari nama
    protected static function booted()
    {
        static::creating(function ($produk) {
            if (empty($produk->slug)) {
                $produk->slug = Str::slug($produk->nama) . '-' . uniqid();
            }
        });
    }

    public function toko()
    {
        return $this->belongsTo(TokoSetting::class, 'toko_id');
    }

    public function kategori()
    {
        return $this->belongsTo(KategoriProduk::class, 'kategori_id', 'kategori_id');
    }

    public function detail()
    {
        return $this->hasOne(DetailProduk::class, 'produk_id');
    }

    public function keranjangs()
    {
        return $this->hasMany(Keranjang::class, 'produk_id');
    }
    
    public function ratings()
    {
        return $this->hasMany(Rating::class, 'produk_id');
    }

    public function getRataRatingAttribute()
    {
        return $this->ratings()->where('is_hidden', false)->avg('rating') ?? 0;
    }

    public function getJumlahRatingAttribute()
    {
        return $this->ratings()->where('is_hidden', false)->count();
    }
}