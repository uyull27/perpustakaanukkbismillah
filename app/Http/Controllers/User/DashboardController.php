<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Buku;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = auth()->id();
        $userName = auth()->user()->name;
        
        $totalPeminjaman = Peminjaman::where('nama_peminjam', $userName)->count();
        $sedangDipinjam = Peminjaman::where('nama_peminjam', $userName)
            ->where('status', 'dipinjam')
            ->count();
        $sudahDikembalikan = Peminjaman::where('nama_peminjam', $userName)
            ->where('status', 'dikembalikan')
            ->count();
        $terlambat = Peminjaman::where('nama_peminjam', $userName)
            ->where('status', 'dipinjam')
            ->where('tanggal_kembali', '<', now())
            ->count();
        
        $peminjamanAktif = Peminjaman::with('buku')
            ->where('nama_peminjam', $userName)
            ->where('status', 'dipinjam')
            ->latest()
            ->take(5)
            ->get();
        
        $bukuTersedia = Buku::with('kategori')
            ->where('stok', '>', 0)
            ->latest()
            ->take(6)
            ->get();

        return view('user.dashboard', compact(
            'totalPeminjaman',
            'sedangDipinjam',
            'sudahDikembalikan',
            'terlambat',
            'peminjamanAktif',
            'bukuTersedia'
        ));
    }
}
