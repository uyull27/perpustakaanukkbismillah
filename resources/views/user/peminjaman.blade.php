@extends('user.layout')

@section('title', 'Riwayat Peminjaman')

@section('content')
<div class="card">
    <div class="card-header bg-white">
        <h5 class="mb-0"><i class="bi bi-clock-history"></i> Riwayat Peminjaman</h5>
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
                        <th>Status</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($peminjamans as $index => $peminjaman)
                    <tr>
                        <td>{{ $peminjamans->firstItem() + $index }}</td>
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
                                <span class="badge bg-info">Menunggu Konfirmasi Pengembalian</span>
                            @elseif($peminjaman->status == 'dikembalikan')
                                <span class="badge bg-secondary">Dikembalikan</span>
                            @elseif($peminjaman->status == 'ditolak')
                                <span class="badge bg-danger">Ditolak</span>
                            @endif
                        </td>
                        <td>
                            @if($peminjaman->status == 'dipinjam')
                                @if($peminjaman->tanggal_kembali < now())
                                    @php
                                        $hariTerlambat = now()->diffInDays($peminjaman->tanggal_kembali);
                                    @endphp
                                    <span class="badge bg-danger">
                                        <i class="bi bi-exclamation-triangle"></i> Terlambat {{ $hariTerlambat }} hari
                                    </span>
                                @else
                                    @php
                                        $sisaHari = now()->diffInDays($peminjaman->tanggal_kembali);
                                    @endphp
                                    <span class="badge bg-info">
                                        Sisa {{ $sisaHari }} hari
                                    </span>
                                @endif
                            @elseif($peminjaman->status == 'dikembalikan')
                                <span class="text-success">
                                    <i class="bi bi-check-circle"></i> Selesai
                                </span>
                            @elseif($peminjaman->status == 'ditolak')
                                <span class="text-danger">
                                    <i class="bi bi-x-circle"></i> Ditolak
                                </span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            @if($peminjaman->status == 'dipinjam')
                                <form action="{{ route('user.peminjaman.ajukan', $peminjaman->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-primary" onclick="return confirm('Ajukan pengembalian buku ini?')">
                                        <i class="bi bi-arrow-return-left"></i> Kembalikan
                                    </button>
                                </form>
                            @elseif($peminjaman->status == 'menunggu_konfirmasi')
                                <span class="badge bg-secondary">Menunggu</span>
                            @elseif($peminjaman->status == 'menunggu_pengembalian')
                                <span class="badge bg-info">Diproses</span>
                            @elseif($peminjaman->status == 'dikembalikan')
                                <a href="{{ route('user.bukti.cetak', $peminjaman->id) }}" class="btn btn-sm btn-success" target="_blank">
                                    <i class="bi bi-printer"></i> Cetak Bukti
                                </a>
                            @elseif($peminjaman->status == 'ditolak')
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center">Tidak ada riwayat peminjaman</td>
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
