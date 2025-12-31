<?php

namespace App\Http\Controllers;

use App\Models\Ulasan;
use App\Models\Tempat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UlasanController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'tempatID' => 'required',
            'rating' => 'required|integer|min:1|max:5',
            'komentar' => 'nullable|string'
        ]);

        // 1. Simpan Ulasan Baru
        Ulasan::create([
            'userID' => Auth::id(),
            'tempatID' => $request->tempatID,
            'rating' => $request->rating,
            'komentar' => $request->komentar,
        ]);

        // 2. LOGIKA HITUNG RATA-RATA (AKUMULASI)
        $rerata = Ulasan::where('tempatID', $request->tempatID)->avg('rating');

        // 3. Update Kolom ratingRataRata di tabel tempats
        Tempat::where('tempatID', $request->tempatID)->update([
            'ratingRataRata' => round($rerata, 1) 
        ]);

        return back()->with('success', 'Ulasan dan rating berhasil dikirim!');
    }
}