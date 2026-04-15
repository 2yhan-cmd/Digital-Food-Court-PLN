<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TokoMidtrans extends Model
{
    protected $table = 'toko_midtrans';

    protected $fillable = [
        'toko_id',
        'server_key',
        'client_key',
        'is_production'
    ];

    public function toko()
    {
        return $this->belongsTo(TokoSetting::class);
    }
}
