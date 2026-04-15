<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApplyPedagang extends Model
{
    use HasFactory;

    protected $table = 'apply_pedagangs';

    protected $fillable = [
        'user_id',
        'nik',
        'nama_toko',
        'deskripsi',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
}