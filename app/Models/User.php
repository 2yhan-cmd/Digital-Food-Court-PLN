<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\TokoSetting;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $primaryKey = 'user_id'; // ✅ TAMBAHKAN INI

    protected $fillable = [
        'username',
        'email',
        'password',
        'role',
        'nama_lengkap',
        'nik',
        'no_telp',
        'foto_profil',
        'province_id',
        'regency_id',
        'district_id',
        'village_id',
        'alamat_lengkap',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /* ======================
       HELPER ROLE
    ======================= */

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isPedagang()
    {
        return $this->role === 'pedagang';
    }

    public function isUser()
    {
        return $this->role === 'user';
    }

    /* ======================
       RELATIONSHIP
    ======================= */

    public function toko()
    {
        return $this->hasOne(TokoSetting::class, 'user_id');
    }

    public function ratings()
    {
        return $this->hasMany(Rating::class, 'user_id', 'user_id');
    }
}