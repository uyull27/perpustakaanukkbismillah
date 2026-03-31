@extends('admin.layout')

@section('title', 'Data Pengembalian')

@section('content')

<!-- Statistik Cards -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center">
                <div class="text-success mb-2" style="font-size: 2rem;">
                    <i class="bi bi-check-circle"></i>
                </div>
                <h3 class="mb-1">{{ $pengembalians->total() }}</h3>
                <p class="text-muted mb-0 small">Total Pengembalian</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center">
                <div class="text-success mb-2" style="font-size: 2rem;">
                    <i class="bi bi-clock"></i>
                </div>
                <h3 class="mb-1">
                    {{ $pengembalians->filter(function($p) { 
                        return $p->updated_at->lte($p->tanggal_kembali); 
                    })->count() }}
                </h3>
                <p class="text-muted mb-0 small">Tepat Waktu</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center">
                <div class="text-danger mb-2" style="font-size: 2rem;">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
                <h3 class="mb-1">
                    {{ $pengembalians->filter(function($p) { 
                        return $p->updated_at->gt($p->tanggal_kembali); 
                    })->count() }}
                </h3>
                <p class="text-muted mb-0 small">Terlambat</p>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Data -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bi bi-arrow-return-left"></i> Data Pengembalian Buku</h5>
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
                        <th width="140">Tgl Dikembalikan</th>
                        <th width="120">Status</th>
                        <th width="140">Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengembalians as $index => $pengembalian)
                    <tr>
                        <td>{{ $pengembalians->firstItem() + $index }}</td>
                        <td><strong>{{ $pengembalian->nama_peminjam }}</strong></td>
                        <td>
                            <strong>{{ $pengembalian->buku->judul }}</strong><br>
                            <small class="text-muted">{{ $pengembalian->buku->penulis }}</small>
                        </td>
                        <td>{{ $pengembalian->tanggal_pinjam->format('d/m/Y') }}</td>
                        <td>{{ $pengembalian->tanggal_kembali->format('d/m/Y') }}</td>
                        <td>{{ $pengembalian->updated_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <span class="badge bg-success">
                                <i class="bi bi-check-circle"></i> Dikembalikan
                            </span>
                        </td>
                        <td>
                            @php
                                $tanggalKembali = $pengembalian->tanggal_kembali;
                                $tanggalDikembalikan = $pengembalian->updated_at;
                                
                                if ($tanggalDikembalikan->gt($tanggalKembali)) {
                                    $hariTerlambat = $tanggalKembali->diffInDays($tanggalDikembalikan);
                                    echo '<span class="badge bg-danger">Terlambat ' . $hariTerlambat . ' hari</span>';
                                } else {
                                    echo '<span class="badge bg-success">Tepat Waktu</span>';
                                }
                            @endphp
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-4">
                            <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                            <p class="text-muted mt-2">Belum ada data pengembalian</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="mt-3">
            {{ $pengembalians->links() }}
        </div>
    </div>
</div>

@endsection
