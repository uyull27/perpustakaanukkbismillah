<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class PengembalianController extends Controller
{
    public function index()
    {
        $peminjamans = Peminjaman::with(['buku'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('petugas.pengembalian.index', compact('peminjamans'));
    }

    public function cetak()
    {
        $peminjamans = Peminjaman::with(['buku'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('petugas.pengembalian.cetak', compact('peminjamans'));
    }
}
