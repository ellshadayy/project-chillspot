<?php

namespace App\Http\Controllers;

use App\Models\Ulasan;
use App\Models\Tempat;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function index()
    {
        // Pengecekan Manual di awal fungsi
        if (Auth::user()->role !== 'admin') {
            return redirect()->route('dashboard')->with('error', 'Akses ditolak! Anda bukan Admin.');
        }

        $stats = [
            'total_tempat' => Tempat::count(),
            'total_ulasan' => Ulasan::count(),
            'total_user' => User::where('role', 'user')->count(),
            'rating_global' => number_format(Ulasan::avg('rating'), 1),
        ];

        $populer = Tempat::withCount('ulasans')
                    ->orderBy('ulasans_count', 'desc')
                    ->take(5)
                    ->get();

        $allUlasan = Ulasan::with(['user', 'tempat'])->latest()->get();

        return view('admin.dashboard', compact('stats', 'populer', 'allUlasan'));
    }

    public function destroyUlasan($id)
    {
        $ulasan = Ulasan::findOrFail($id);
        $ulasan->delete();

        return back()->with('success', 'Ulasan berhasil dihapus oleh Admin!');
    }

    public function create()
    {
        return view('admin.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'namaTempat' => 'required',
            'lokasi' => 'required',
            'aktivitas' => 'required',
            'tipe' => 'required',
            'kapasitas' => 'required|integer',
        ]);

        $data = $request->all();

        try {
            if ($request->hasFile('foto')) {
                // Operasi File System yang berisiko
                $file = $request->file('foto');
                $namaFile = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('img'), $namaFile);
                $data['foto'] = $namaFile;
            }

            // Operasi Database yang berisiko
            Tempat::create($data); 
        
        return redirect()->route('admin.dashboard')->with('success', 'Tempat baru berhasil ditambahkan!');

        } catch (Exception $e) {
            // Log Error untuk Analisis
            Log::error('Gagal menambahkan tempat baru: ' . $e->getMessage()); 
            
            // Kembalikan ke halaman sebelumnya dengan pesan error
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan sistem saat menyimpan data. Error: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $tempat = Tempat::findOrFail($id);
        return view('admin.edit', compact('tempat'));
    }

    public function update(Request $request, $id)
    {
    $tempat = Tempat::findOrFail($id);
    
    // Simpan validasi ke variabel agar bisa dipakai
    $validatedData = $request->validate([
        'namaTempat' => 'required',
        'lokasi'     => 'required',
        'aktivitas'  => 'required', 
        'tipe'       => 'required', 
        'kapasitas'  => 'required|numeric', 
        'linkGmaps'  => 'required',
        'deskripsi'  => 'required',
        'foto'       => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
    ]);

    if ($request->hasFile('foto')) {
        // --- PROSES HAPUS FOTO LAMA ---
        if ($tempat->foto && file_exists(public_path('img/' . $tempat->foto))) {
            unlink(public_path('img/' . $tempat->foto));
        }

        // --- PROSES UPLOAD FOTO BARU ---
        $file = $request->file('foto');
        $namaFile = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('img'), $namaFile);
        
        // Masukkan nama file baru ke array data yang akan diupdate
        $validatedData['foto'] = $namaFile;
    }

    // Update hanya menggunakan data yang sudah tervalidasi
    $tempat->update($validatedData);

    return redirect()->route('admin.dashboard')->with('success', 'Data tempat berhasil diperbarui!');
    }

    public function destroyTempat($id)
    {
        $tempat = Tempat::findOrFail($id);
        $tempat->delete();
        return back()->with('success', 'Tempat berhasil dihapus!');
    }
}