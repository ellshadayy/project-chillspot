<?php

namespace App\Http\Controllers;

use App\Models\Tempat;
use Illuminate\Http\Request;

class TempatController extends Controller
{
    public function index(Request $request)
    {
        // 1. Ambil Input dari URL
        $search = $request->input('search');
        $aktivitas = $request->input('aktivitas');
        $tipe = $request->input('tipe');
        $kapasitas_input = $request->input('kapasitas'); 

        // 2. Mulai Query (Siapkan Wadah Data)
        $query = Tempat::query();

        // --- LOGIKA FILTER ---

        // A. Filter Nama / Lokasi
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('namaTempat', 'like', "%{$search}%")
                  ->orWhere('lokasi', 'like', "%{$search}%");
            });
        }

        // B. Filter Aktivitas
        if ($aktivitas) {
            $words = explode(' ', $aktivitas);
            $query->where(function($q) use ($words) {
                foreach ($words as $word) {
                    $q->where('aktivitas', 'like', "%{$word}%");
                }
            });
        }

        // C. Filter Tipe Area (Indoor/Outdoor)
        if ($tipe) {
            if ($tipe == 'Indoor') {
                $query->where('tipe', 'like', '%Indoor%')
                      ->where('tipe', 'not like', '%Outdoor%');

            } elseif ($tipe == 'Outdoor') {
                $query->where('tipe', 'like', '%Outdoor%')
                      ->where('tipe', 'not like', '%Indoor%');

            } elseif ($tipe == 'Keduanya') {
                $query->where('tipe', 'like', '%Indoor%')
                      ->where('tipe', 'like', '%Outdoor%');

            } else {
                $query->where('tempatID', -1);
            }
        }

        // D. Filter Kapasitas
        if ($kapasitas_input) {
            // Cari kapasitas yang >= input, urutkan dari yang terkecil
            $query->where('kapasitas', '>=', $kapasitas_input)
                  ->orderBy('kapasitas', 'asc'); 
        } else {
            // Default: Urutkan dari data terbaru jika tidak ada filter kapasitas
            $query->latest();
        }

        // 3. EKSEKUSI DATA (Handling Missing Value terjadi di sini)
        $tempats = $query->inRandomOrder()->get();
        
        // 4. Fitur Acak (Kocok)
        $tempat_acak = null;
        if ($request->has('acak')) {
            $tempat_acak = Tempat::inRandomOrder()->first();
        }

        // 5. Kirim ke View
        return view('dashboard', compact('tempats', 'tempat_acak'));
    }

    public function show($id)
    {
        $tempat = Tempat::with(['ulasans.user'])->where('tempatID', $id)->firstOrFail();
    
        return view('tempats.show', compact('tempat'));
    }
    
  
    public function kocokAcak()
    {
        $tempatAcak = Tempat::inRandomOrder()->first();
        $tempats = Tempat::all(); 

        return view('dashboard', [
            'tempat_acak' => $tempatAcak,
            'tempats' => $tempats
        ]);
    }
}