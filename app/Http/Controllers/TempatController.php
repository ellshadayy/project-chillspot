<?php

namespace App\Http\Controllers;

use App\Models\Tempat;
use App\Models\Ulasan;
use Illuminate\Http\Request;

class TempatController extends Controller
{
public function index(Request $request)
{
    $search = $request->input('search');
    $aktivitas = $request->input('aktivitas');
    $tipe = $request->input('tipe');
    $kapasitas_input = $request->input('kapasitas'); 

    $query = Tempat::query();

    // 1. Pencarian Nama & Lokasi
    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('namaTempat', 'like', "%{$search}%")
              ->orWhere('lokasi', 'like', "%{$search}%");
        });
    }

    // 2. Aktivitas 
    if ($aktivitas) {

        $words = explode(' ', $aktivitas);
        $query->where(function($q) use ($words) {
            foreach ($words as $word) {
                $q->where('aktivitas', 'like', "%{$word}%");
            }
        });
    }

    // 3. Tipe Area 
    if ($tipe) {
        if ($tipe == 'Indoor') {
            // Hanya cari yang mengandung Indoor
            $query->where('tipe', 'like', '%Indoor%')
                  ->where('tipe', 'not like', '%Outdoor%');
        } elseif ($tipe == 'Outdoor') {
            // Hanya cari yang mengandung Outdoor
            $query->where('tipe', 'like', '%Outdoor%')
                  ->where('tipe', 'not like', '%Indoor%');
        } elseif ($tipe == 'Keduanya') {
            $query->where('tipe', 'like', '%Indoor%')
                  ->where('tipe', 'like', '%Outdoor%');
        }
    }

    // 4. Kapasitas (Angka terdekat >= Input)
    if ($kapasitas_input) {
        $query->where('kapasitas', '>=', $kapasitas_input)
              ->orderBy('kapasitas', 'asc'); // Mengurutkan dari yang paling mendekati angka input
    } else {
        $query->latest();
    }

    $allTempat = $query->inRandomOrder()->get();
    
    $tempat_acak = null;
    if ($request->has('acak')) {
        $tempat_acak = Tempat::inRandomOrder()->first();
    }

    return view('dashboard', compact('allTempat', 'tempat_acak'));
}

    public function kocokAcak()
    {
        $tempatAcak = Tempat::inRandomOrder()->first();
        
        $allTempat = Tempat::all();

        return view('dashboard', [
            'tempat' => $tempatAcak,
            'allTempat' => $allTempat
        ]);
    }

    public function show($id)
    {
        // Ambil detail tempat beserta semua ulasannya dan nama user yang mengulas
        $tempat = Tempat::with(['ulasans.user'])->where('tempatID', $id)->firstOrFail();
    
        return view('tempats.show', compact('tempat'));
    }
}