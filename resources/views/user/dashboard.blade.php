@extends('user.layout')

@section('title', 'Dashboard')

@section('content')
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card stat-card" style="border-left-color: #667eea;">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-muted">Total Peminjaman</h6>
                        <h2>{{ $totalPeminjaman }}</h2>
                    </div>
                    <div class="text-primary">
                        <i class="bi bi-book fs-1"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card" style="border-left-color: #ffc107;">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-muted">Sedang Dipinjam</h6>
                        <h2>{{ $sedangDipinjam }}</h2>
                    </div>
                    <div class="text-warning">
                        <i class="bi bi-hourglass-split fs-1"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card" style="border-left-color: #28a745;">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-muted">Sudah Dikembalikan</h6>
                        <h2>{{ $sudahDikembalikan }}</h2>
                    </div>
                    <div class="text-success">
                        <i class="bi bi-check-circle fs-1"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card" style="border-left-color: #dc3545;">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-muted">Terlambat</h6>
                        <h2>{{ $terlambat }}</h2>
                    </div>
                    <div class="text-danger">
                        <i class="bi bi-exclamation-triangle fs-1"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-clock-history"></i> Peminjaman Aktif</h5>
            </div>
            <div class="card-body">
                @forelse($peminjamanAktif as $pinjam)
                <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                    <div>
                        <h6 class="mb-1">{{ $pinjam->buku->judul }}</h6>
                        <small class="text-muted">
                            <i class="bi bi-calendar"></i> {{ $pinjam->tanggal_pinjam->format('d/m/Y') }}
                        </small>
                    </div>
                    <div class="text-end">
                        <span class="badge {{ $pinjam->tanggal_kembali < now() ? 'bg-danger' : 'bg-warning' }}">
                            Kembali: {{ $pinjam->tanggal_kembali->format('d/m/Y') }}
                        </span>
                    </div>
                </div>
                @empty
                <p class="text-center text-muted">Tidak ada peminjaman aktif</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-book-half"></i> Buku Tersedia</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    @forelse($bukuTersedia as $buku)
                    <div class="col-md-6 mb-3">
                        <div class="card h-100">
                            <div class="card-body p-2">
                                <div class="d-flex">
                                    @if($buku->cover)
                                        <img src="{{ asset('storage/' . $buku->cover) }}" alt="Cover" width="60" class="rounded me-2">
                                    @else
                                        <div class="bg-secondary text-white rounded d-flex align-items-center justify-content-center me-2" style="width: 60px; height: 80px;">
                                            <i class="bi bi-book"></i>
                                        </div>
                                    @endif
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1" style="font-size: 14px;">{{ Str::limit($buku->judul, 30) }}</h6>
                                        <small class="text-muted d-block">{{ $buku->penulis }}</small>
                                        <span class="badge bg-success mt-1">Stok: {{ $buku->stok }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <p class="text-center text-muted">Tidak ada buku tersedia</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
