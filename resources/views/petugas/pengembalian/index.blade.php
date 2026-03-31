@extends('petugas.layout')

@section('title', 'Laporan Peminjaman dan Pengembalian')

@section('content')

<!-- Statistik Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center">
                <div class="text-warning mb-2" style="font-size: 2rem;">
                    <i class="bi bi-clock-history"></i>
                </div>
                <h3 class="mb-1">{{ $peminjamans->where('status', 'menunggu_konfirmasi')->count() }}</h3>
                <p class="text-muted mb-0 small">Menunggu Konfirmasi</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center">
                <div class="text-success mb-2" style="font-size: 2rem;">
                    <i class="bi bi-book"></i>
                </div>
                <h3 class="mb-1">{{ $peminjamans->where('status', 'dipinjam')->count() }}</h3>
                <p class="text-muted mb-0 small">Sedang Dipinjam</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center">
                <div class="text-info mb-2" style="font-size: 2rem;">
                    <i class="bi bi-arrow-return-left"></i>
                </div>
                <h3 class="mb-1">{{ $peminjamans->where('status', 'menunggu_pengembalian')->count() }}</h3>
                <p class="text-muted mb-0 small">Menunggu Pengembalian</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center">
                <div class="text-secondary mb-2" style="font-size: 2rem;">
                    <i class="bi bi-check-circle"></i>
                </div>
                <h3 class="mb-1">{{ $peminjamans->where('status', 'dikembalikan')->count() }}</h3>
                <p class="text-muted mb-0 small">Dikembalikan</p>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Data -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bi bi-file-text"></i> Laporan Peminjaman dan Pengembalian</h5>
        <a href="{{ route('petugas.pengembalian.cetak') }}" target="_blank" class="btn btn-primary">
            <i class="bi bi-printer"></i> Cetak Laporan
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th width="60">No</th>
                        <th>Nama Peminjam</th>
                        <th>Judul Buku</th>
                        <th width="110">Tgl Pinjam</th>
                        <th width="110">Tgl Kembali</th>
                        <th width="150">Status</th>
                        <th width="200" class="text-center" style="white-space: nowrap;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($peminjamans as $index => $peminjaman)
                    <tr>
                        <td>{{ $peminjamans->firstItem() + $index }}</td>
                        <td><strong>{{ $peminjaman->nama_peminjam }}</strong></td>
                        <td>
                            <strong>{{ $peminjaman->buku->judul }}</strong><br>
                            <small class="text-muted">{{ $peminjaman->buku->penulis }}</small>
                        </td>
                        <td>{{ $peminjaman->tanggal_pinjam->format('d/m/Y') }}</td>
                        <td>{{ $peminjaman->tanggal_kembali->format('d/m/Y') }}</td>
                        <td>
                            @if($peminjaman->status == 'menunggu_konfirmasi')
                                <span class="badge bg-warning">Menunggu Konfirmasi</span>
                            @elseif($peminjaman->status == 'dipinjam')
                                <span class="badge bg-success">Dipinjam</span>
                            @elseif($peminjaman->status == 'menunggu_pengembalian')
                                <span class="badge bg-info">Menunggu Pengembalian</span>
                            @elseif($peminjaman->status == 'dikembalikan')
                                <span class="badge bg-secondary">Dikembalikan</span>
                            @elseif($peminjaman->status == 'ditolak')
                                <span class="badge bg-danger">Ditolak</span>
                            @endif
                        </td>
                        <td class="text-center" style="white-space: nowrap;">
                            @if($peminjaman->status == 'menunggu_konfirmasi')
                                <form action="{{ route('petugas.peminjaman.konfirmasi', $peminjaman->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Konfirmasi peminjaman ini?')">
                                        <i class="bi bi-check-circle"></i> Setuju
                                    </button>
                                </form>
                                <form action="{{ route('petugas.peminjaman.tolak', $peminjaman->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Tolak peminjaman ini?')">
                                        <i class="bi bi-x-circle"></i> Tolak
                                    </button>
                                </form>
                            @elseif($peminjaman->status == 'menunggu_pengembalian')
                                <form action="{{ route('petugas.peminjaman.konfirmasi_pengembalian', $peminjaman->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-primary" onclick="return confirm('Konfirmasi pengembalian ini?')">
                                        <i class="bi bi-check-circle"></i> Konfirmasi
                                    </button>
                                </form>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4">
                            <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                            <p class="text-muted mt-2">Belum ada data peminjaman</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="mt-3">
            {{ $peminjamans->links() }}
        </div>
    </div>
</div>

@endsection
