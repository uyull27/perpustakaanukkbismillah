@extends('user.layout')

@section('title', 'Riwayat Pengembalian')

@section('content')
<div class="card">
    <div class="card-header bg-white">
        <h5 class="mb-0"><i class="bi bi-arrow-return-left"></i> Riwayat Pengembalian</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Judul Buku</th>
                        <th>Tanggal Pinjam</th>
                        <th>Tanggal Kembali</th>
                        <th>Durasi</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengembalians as $index => $pengembalian)
                    <tr>
                        <td>{{ $pengembalians->firstItem() + $index }}</td>
                        <td>
                            <strong>{{ $pengembalian->buku->judul }}</strong><br>
                            <small class="text-muted">{{ $pengembalian->buku->penulis }}</small>
                        </td>
                        <td>{{ $pengembalian->tanggal_pinjam->format('d/m/Y') }}</td>
                        <td>{{ $pengembalian->tanggal_kembali->format('d/m/Y') }}</td>
                        <td>
                            @php
                                $durasi = $pengembalian->tanggal_pinjam->diffInDays($pengembalian->tanggal_kembali);
                            @endphp
                            {{ $durasi }} hari
                        </td>
                        <td>
                            <span class="badge bg-success">
                                <i class="bi bi-check-circle"></i> Dikembalikan
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">Belum ada riwayat pengembalian</td>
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
