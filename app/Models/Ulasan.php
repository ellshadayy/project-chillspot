<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ulasan extends Model
{
    protected $table = 'ulasans';
    protected $primaryKey = 'ulasanID';
    protected $fillable = ['userID', 'tempatID', 'rating', 'komentar'];

    public function tempat()
    {
        return $this->belongsTo(Tempat::class, 'tempatID', 'tempatID');
    }

    public function user()
    {
    // Ini menghubungkan Ulasan dengan User yang menulisnya
    return $this->belongsTo(User::class, 'userID', 'id');
    }
}