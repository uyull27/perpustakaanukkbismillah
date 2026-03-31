<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Ulasan;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class UlasanController extends Controller
{
    public function index()
    {
        $userId = auth()->id();
        
        // Ambil buku yang sudah dikembalikan dan belum diulas
        $bukuDikembalikan = Peminjaman::with('buku')
            ->where('nama_peminjam', auth()->user()->name)
            ->where('status', 'dikembalikan')
            ->whereNotIn('buku_id', function($query) use ($userId) {
                $query->select('buku_id')
                    ->from('ulasans')
                    ->where('user_id', $userId);
            })
            ->get()
            ->unique('buku_id');
        
        // Ambil ulasan yang sudah dibuat
        $ulasans = Ulasan::with('buku')
            ->where('user_id', $userId)
            ->latest()
            ->get();
        
        return view('user.ulasan', compact('bukuDikembalikan', 'ulasans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'buku_id' => 'required|exists:bukus,id',
            'rating' => 'required|integer|min:1|max:5',
            'ulasan' => 'nullable|string'
        ]);

        // Cek apakah user sudah pernah mengulas buku ini
        $sudahUlas = Ulasan::where('user_id', auth()->id())
            ->where('buku_id', $request->buku_id)
            ->exists();

        if ($sudahUlas) {
            return back()->with('error', 'Anda sudah memberikan ulasan untuk buku ini');
        }

        Ulasan::create([
            'user_id' => auth()->id(),
            'buku_id' => $request->buku_id,
            'rating' => $request->rating,
            'ulasan' => $request->ulasan
        ]);

        return back()->with('success', 'Ulasan berhasil ditambahkan');
    }
}
