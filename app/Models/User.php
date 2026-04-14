<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * =================================================
     * MASS ASSIGNMENT
     * =================================================
     * Kolom yang boleh diisi langsung (fillable)
     */
    protected $fillable = [
        'name',     // nama lengkap
        'email',    // email unik
        'password', // password
        'role',     // admin / siswa
    ];

    /**
     * =================================================
     * HIDDEN
     * =================================================
     * Kolom yang disembunyikan saat output JSON / array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * =================================================
     * CASTS
     * =================================================
     * Konversi tipe data otomatis
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed', // Laravel 12+ otomatis hash
    ];

    /**
     * =================================================
     * RELASI
     * =================================================
     * Relasi User → Member (1 user → 1 member)
     */
    public function member()
    {
        return $this->hasOne(Member::class, 'user_id');
    }

    /**
     * =================================================
     * HELPER ROLE
     * =================================================
     * Fungsi untuk cek role user dengan mudah
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isSiswa(): bool
    {
        return $this->role === 'siswa';
    }

    
    public function loans()
    {
        return $this->hasMany(Loan::class, 'user_id');
    }
     
}
