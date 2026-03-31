<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBuku = Buku::count();
        $bukuTersedia = Buku::where('stok', '>', 0)->count();
        $totalPeminjaman = Peminjaman::where('status', 'dipinjam')->count();
        $totalPengembalian = Peminjaman::where('status', 'dikembalikan')->count();
        
        $bukuList = Buku::with('kategori')->latest()->take(10)->get();
        $peminjamanAktif = Peminjaman::with('buku')
            ->where('status', 'dipinjam')
            ->latest()
            ->take(10)
            ->get();
        $pengembalianTerbaru = Peminjaman::with('buku')
            ->where('status', 'dikembalikan')
            ->latest()
            ->take(10)
            ->get();

        return view('petugas.dashboard', compact(
            'totalBuku',
            'bukuTersedia',
            'totalPeminjaman',
            'totalPengembalian',
            'bukuList',
            'peminjamanAktif',
            'pengembalianTerbaru'
        ));
    }
}
