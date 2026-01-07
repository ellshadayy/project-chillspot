<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bookmark extends Model
{
    protected $table = 'bookmarks';
    protected $primaryKey = 'bookmarkID';

    
    protected $fillable = [
        'userID',
        'tempatID',
        'tanggalSimpan'
    ];
    public function tempat()
    {
    return $this->belongsTo(Tempat::class, 'tempatID', 'tempatID');
    }
}