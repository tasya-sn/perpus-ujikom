<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    use HasFactory;

    /**
     * Mass assignment
     */
    protected $fillable = [
        'user_id',
        'nis',
        'nama',
        'kelas',
        'no_hp',
    ];

    /**
     * =================================================
     * RELASI
     * =================================================
     * Member → User (1 member → 1 akun)
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * =================================================
     * RELASI LAIN
     * =================================================
     * Misal member → loans
     */
    public function loans()
    {
        return $this->hasMany(Loan::class);
    }
}
