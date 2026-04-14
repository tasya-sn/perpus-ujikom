<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Loan; // ⬅️ WAJIB DITAMBAHKAN

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
       'judul', 
        'pengarang',
        'category', 
        'stok', 
        'deskripsi', 
        'jumlah_halaman', 
        'foto',
        'penerbit',
        'tahun_terbit',
    ];

    public function loans()
    {
        return $this->hasMany(Loan::class);
    }
}