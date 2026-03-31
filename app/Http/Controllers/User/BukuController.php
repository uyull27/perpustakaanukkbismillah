<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function index()
    {
        $bukus = Buku::with('kategori')
            ->where('stok', '>', 0)
            ->latest()
            ->paginate(12);
        
        return view('user.buku.index', compact('bukus'));
    }

    public function pinjam(Request $request, $id)
    {
        $request->validate([
            'nama_peminjam'  => 'required|string|max:255',
            'no_telepon'     => 'required|string|max:20',
            'tanggal_kembali'=> 'required|date|after:today',
        ]);

        // Simpan no_telepon ke profil user jika belum ada
        $user = auth()->user();
        if (empty($user->no_telepon)) {
            $user->update(['no_telepon' => $request->no_telepon]);
        }

        $buku = Buku::findOrFail($id);

        if ($buku->stok <= 0) {
            return back()->with('error', 'Stok buku tidak tersedia');
        }

        // Cek apakah user sudah meminjam buku ini dan belum dikembalikan
        $sudahPinjam = Peminjaman::where('nama_peminjam', $request->nama_peminjam)
            ->where('buku_id', $id)
            ->whereIn('status', ['menunggu_konfirmasi', 'dipinjam', 'menunggu_pengembalian'])
            ->exists();

        if ($sudahPinjam) {
            return back()->with('error', 'Anda sudah meminjam buku ini atau masih menunggu konfirmasi');
        }

        Peminjaman::create([
            'nama_peminjam'   => $request->nama_peminjam,
            'buku_id'         => $id,
            'tanggal_pinjam'  => now(),
            'tanggal_kembali' => $request->tanggal_kembali,
            'status'          => 'menunggu_konfirmasi',
        ]);

        return redirect()->route('user.peminjaman')
            ->with('success', 'Permintaan peminjaman berhasil dikirim. Menunggu konfirmasi dari petugas/admin');
    }
}
