<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Buku;
use App\Models\Kategori;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik
        $totalBuku = Buku::count();
        $totalKategori = Kategori::count();
        $totalUser = User::where('role', 'user')->count();
        $totalPetugas = User::where('role', 'petugas')->count();

        // History terbaru (ambil 5 terakhir)
        $historyBuku = Buku::latest()->take(5)->get();
        $historyUser = User::latest()->take(5)->get();
        $historyKategori = Kategori::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalBuku',
            'totalKategori',
            'totalUser',
            'totalPetugas',
            'historyBuku',
            'historyUser',
            'historyKategori'
        ));
    }
}