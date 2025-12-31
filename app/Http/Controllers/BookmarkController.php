<?php

namespace App\Http\Controllers;

use App\Models\Bookmark;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class BookmarkController extends Controller
{
    public function store(Request $request)
    {
        // Validasi agar tidak menduplikasi bookmark yang sama
        $exists = Bookmark::where('userID', Auth::id())
                          ->where('tempatID', $request->tempatID)
                          ->exists();

        if (!$exists) {
            Bookmark::create([
                'userID' => Auth::id(),
                'tempatID' => $request->tempatID,
                'tanggalSimpan' => Carbon::now(), // Sesuai atribut di Class Diagram
            ]);
            return back()->with('success', 'Tempat berhasil disimpan ke Bookmark!');
        }

        return back()->with('info', 'Tempat ini sudah ada di Bookmark kamu.');
    }

    public function index(){
    // Mengambil semua bookmark milik user yang sedang login beserta info tempatnya
    $bookmarks = Bookmark::where('userID', auth()->id())->with('tempat')->get();
    
    return view('bookmarks.index', compact('bookmarks'));
    }

    public function destroy($id)
{
    // Cari bookmark berdasarkan ID dan pastikan milik user yang login
    $bookmark = Bookmark::where('bookmarkID', $id)
                        ->where('userID', auth()->id())
                        ->firstOrFail();

    $bookmark->delete();

    return back()->with('success', 'Tempat berhasil dihapus dari bookmark!');
}

}