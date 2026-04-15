<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $fillable = [
        'order_id',
        'user_id',
        'toko_id',
        'total_harga',
        'nama_penerima',
        'no_telp',
        'province_id',
        'province_name',
        'city_id',
        'city_name',
        'district_id',
        'district_name',
        'village_id',
        'village_name',
        'alamat_lengkap',
        'status',
        'status_pengiriman', // ← baru
        'snap_token',
        'payment_type',
        
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function items()
    {
        return $this->hasMany(TransaksiItem::class, 'transaksi_id');
    }

    // ── Helper label & badge ─────────────────────────────────────────────────

    public function labelPengiriman(): string
    {
        return match ($this->status_pengiriman) {
            'dalam_pengiriman' => 'Dalam Pengiriman',
            'diterima'         => 'Diterima',
            default            => 'Menunggu Pengiriman',
        };
    }

    public function badgePengiriman(): string
    {
        return match ($this->status_pengiriman) {
            'dalam_pengiriman' => 'bg-primary',
            'diterima'         => 'bg-success',
            default            => 'bg-secondary',
        };
    }
    public function toko()
{
    return $this->belongsTo(\App\Models\TokoSetting::class, 'toko_id');
}
}