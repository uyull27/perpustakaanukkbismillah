@extends('petugas.layout')

@section('title', 'Data Buku')

@section('content')
<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bi bi-book"></i> Data Buku</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Cover</th>
                        <th>Judul</th>
                        <th>Penulis</th>
                        <th>Penerbit</th>
                        <th>Tahun</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bukus as $index => $buku)
                    <tr>
                        <td>{{ $bukus->firstItem() + $index }}</td>
                        <td>
                            @if($buku->cover)
                                <img src="{{ asset('storage/' . $buku->cover) }}" alt="Cover" width="50" class="rounded">
                            @else
                                <div class="bg-secondary text-white rounded d-flex align-items-center justify-content-center" style="width: 50px; height: 70px;">
                                    <i class="bi bi-book"></i>
                                </div>
                            @endif
                        </td>
                        <td>{{ $buku->judul }}</td>
                        <td>{{ $buku->penulis }}</td>
                        <td>{{ $buku->penerbit }}</td>
                        <td>{{ $buku->tahun_terbit }}</td>
                        <td>
                            <span class="badge bg-secondary">
                                {{ $buku->kategori->nama_kategori ?? '-' }}
                            </span>
                        </td>
                        <td>{{ $buku->stok }}</td>
                        <td>
                            @if($buku->stok > 0)
                                <span class="badge bg-success">Tersedia</span>
                            @else
                                <span class="badge bg-danger">Habis</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center">Belum ada data buku</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="mt-3">
            {{ $bukus->links() }}
        </div>
    </div>
</div>
@endsection
