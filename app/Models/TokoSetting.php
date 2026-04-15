<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TokoSetting extends Model
{
    use HasFactory;

    protected $table = 'toko_settings';

    protected $fillable = [
        'user_id',
        'nama_toko',
        'jam_buka',
        'jam_tutup',
        'deskripsi',
        'logo',
        'alamat',
        'province_id',
        'regency_id',
        'district_id',
        'village_id',
        'latitude',
        'longitude',
        'maps_url',
        'background_toko',
        'no_whatsapp',
        'foto_qris',
        'no_telepon',
        'instagram',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function produks()
    {
        return $this->hasMany(Produk::class, 'toko_id');
    }
}
