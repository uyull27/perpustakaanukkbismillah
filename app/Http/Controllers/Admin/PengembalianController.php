<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class PengembalianController extends Controller
{
    public function index()
    {
        $pengembalians = Peminjaman::with('buku')
            ->where('status', 'dikembalikan')
            ->latest()
            ->paginate(15);
        
        return view('admin.pengembalian.index', compact('pengembalians'));
    }
}
