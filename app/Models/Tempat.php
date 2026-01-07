<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tempat extends Model
{
    use HasFactory;
    protected $table = 'tempats';

    
    protected $primaryKey = 'tempatID';

    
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
    
    return $this->hasMany(Ulasan::class, 'tempatID', 'tempatID');
    }
}


