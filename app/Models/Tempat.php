<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tempat extends Model
{
    // Nama tabel di database
    protected $table = 'tempats';

    // Nama Primary Key-nya (karena kamu pakai tempatID, bukan id)
    protected $primaryKey = 'tempatID';

    // Kolom yang boleh diisi
    protected $fillable = [
        'namaTempat', 
        'lokasi', 
        'aktivitas',
        'tipe', 
        'kapasitas',
        'linkGmaps',
        'deskripsi',
        'foto',
    ];

    public function ulasans()
    {
    // Ini menghubungkan Tempat dengan banyak Ulasan
    return $this->hasMany(Ulasan::class, 'tempatID', 'tempatID');
    }
}


