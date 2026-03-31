@extends('user.layout')

@section('title', 'Bukti Peminjaman')

@section('content')
<div class="card">
    <div class="card-header bg-white">
        <h5 class="mb-0"><i class="bi bi-file-earmark-text"></i> Bukti Peminjaman</h5>
    </div>
    <div class="card-body">
        @forelse($peminjamans as $peminjaman)
        <div class="card mb-3">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8">
                        <h6 class="mb-3">Bukti Peminjaman #{{ $peminjaman->id }}</h6>
                        <table class="table table-sm table-borderless">
                            <tr>
                                <td width="150"><strong>Nama Peminjam</strong></td>
                                <td>: {{ $peminjaman->nama_peminjam }}</td>
                            </tr>
                            <tr>
                                <td><strong>Judul Buku</strong></td>
                                <td>: {{ $peminjaman->buku->judul }}</td>
                            </tr>
                            <tr>
                                <td><strong>Penulis</strong></td>
                                <td>: {{ $peminjaman->buku->penulis }}</td>
                            </tr>
                            <tr>
                                <td><strong>Tanggal Pinjam</strong></td>
                                <td>: {{ $peminjaman->tanggal_pinjam->format('d F Y') }}</td>
                            </tr>
                            <tr>
                                <td><strong>Tanggal Kembali</strong></td>
                                <td>: {{ $peminjaman->tanggal_kembali->format('d F Y') }}</td>
                            </tr>
                            <tr>
                                <td><strong>Status</strong></td>
                                <td>: 
                                    @if($peminjaman->status == 'dipinjam')
                                        <span class="badge bg-warning">Sedang Dipinjam</span>
                                    @else
                                        <span class="badge bg-success">Dikembalikan</span>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-4 text-end">
                        @if($peminjaman->buku->cover)
                            <img src="{{ asset('storage/' . $peminjaman->buku->cover) }}" alt="Cover" class="img-fluid rounded" style="max-height: 200px;">
                        @else
                            <div class="bg-secondary text-white rounded d-flex align-items-center justify-content-center" style="height: 200px;">
                                <i class="bi bi-book" style="font-size: 3rem;"></i>
                            </div>
                        @endif
                        <button class="btn btn-sm btn-primary mt-2 w-100" onclick="window.print()">
                            <i class="bi bi-printer"></i> Cetak Bukti
                        </button>
                    </div>
                </div>
                <hr>
                <small class="text-muted">
                    <i class="bi bi-info-circle"></i> Simpan bukti ini sebagai tanda peminjaman buku
                </small>
            </div>
        </div>
        @empty
        <div class="text-center py-5">
            <i class="bi bi-file-earmark-text text-muted" style="font-size: 4rem;"></i>
            <p class="text-muted mt-3">Belum ada bukti peminjaman</p>
        </div>
        @endforelse
        
        <div class="mt-3">
            {{ $peminjamans->links() }}
        </div>
    </div>
</div>
@endsection
