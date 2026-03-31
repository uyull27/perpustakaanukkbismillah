<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Buku;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index()
    {
        $peminjamans = Peminjaman::with('buku')->latest()->paginate(15);
        return view('petugas.peminjaman.index', compact('peminjamans'));
    }

    public function konfirmasiPeminjaman($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        
        if ($peminjaman->status != 'menunggu_konfirmasi') {
            return back()->with('error', 'Status peminjaman tidak valid');
        }

        $buku = $peminjaman->buku;
        
        if ($buku->stok <= 0) {
            return back()->with('error', 'Stok buku tidak tersedia');
        }

        // Update status dan kurangi stok
        $peminjaman->update(['status' => 'dipinjam']);
        $buku->decrement('stok');

        return back()->with('success', 'Peminjaman berhasil dikonfirmasi');
    }

    public function tolakPeminjaman($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        
        if ($peminjaman->status != 'menunggu_konfirmasi') {
            return back()->with('error', 'Status peminjaman tidak valid');
        }

        $peminjaman->update(['status' => 'ditolak']);

        return back()->with('success', 'Peminjaman ditolak');
    }

    public function konfirmasiPengembalian($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        
        if ($peminjaman->status != 'menunggu_pengembalian') {
            return back()->with('error', 'Status pengembalian tidak valid');
        }

        $buku = $peminjaman->buku;

        // Update status dan tambah stok
        $peminjaman->update(['status' => 'dikembalikan']);
        $buku->increment('stok');

        return back()->with('success', 'Pengembalian berhasil dikonfirmasi');
    }
}
