<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function riwayatPeminjaman()
    {
        $userName = auth()->user()->name;
        $peminjamans = Peminjaman::with('buku')
            ->where('nama_peminjam', $userName)
            ->latest()
            ->paginate(10);
        
        return view('user.peminjaman', compact('peminjamans'));
    }

    public function ajukanPengembalian($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        
        if ($peminjaman->nama_peminjam != auth()->user()->name) {
            return back()->with('error', 'Akses ditolak');
        }

        if ($peminjaman->status != 'dipinjam') {
            return back()->with('error', 'Status peminjaman tidak valid');
        }

        $peminjaman->update(['status' => 'menunggu_pengembalian']);

        return back()->with('success', 'Pengajuan pengembalian berhasil. Menunggu konfirmasi dari petugas/admin');
    }

    public function riwayatPengembalian()
    {
        $userName = auth()->user()->name;
        $pengembalians = Peminjaman::with('buku')
            ->where('nama_peminjam', $userName)
            ->where('status', 'dikembalikan')
            ->latest()
            ->paginate(10);
        
        return view('user.pengembalian', compact('pengembalians'));
    }

    public function buktiPeminjaman()
    {
        $userName = auth()->user()->name;
        $peminjamans = Peminjaman::with('buku')
            ->where('nama_peminjam', $userName)
            ->latest()
            ->paginate(10);
        
        return view('user.bukti', compact('peminjamans'));
    }

    public function cetakBukti($id)
    {
        $peminjaman = Peminjaman::with('buku')->findOrFail($id);
        
        if ($peminjaman->nama_peminjam != auth()->user()->name) {
            abort(403, 'Akses ditolak');
        }

        return view('user.cetak-bukti', compact('peminjaman'));
    }
}
