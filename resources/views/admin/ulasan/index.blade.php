@extends('admin.layout')

@section('title', 'Data Ulasan')

@section('content')

<!-- Statistik Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center">
                <div class="text-primary mb-2" style="font-size: 2rem;">
                    <i class="bi bi-chat-square-text"></i>
                </div>
                <h3 class="mb-1">{{ $ulasans->total() }}</h3>
                <p class="text-muted mb-0 small">Total Ulasan</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center">
                <div class="text-warning mb-2" style="font-size: 2rem;">
                    <i class="bi bi-star-fill"></i>
                </div>
                <h3 class="mb-1">
                    @php
                        $avgRating = \App\Models\Ulasan::avg('rating');
                    @endphp
                    {{ number_format($avgRating, 1) }}
                </h3>
                <p class="text-muted mb-0 small">Rata-rata Rating</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center">
                <div class="text-success mb-2" style="font-size: 2rem;">
                    <i class="bi bi-hand-thumbs-up"></i>
                </div>
                <h3 class="mb-1">{{ \App\Models\Ulasan::where('rating', '>=', 4)->count() }}</h3>
                <p class="text-muted mb-0 small">Rating Tinggi (4-5)</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center">
                <div class="text-danger mb-2" style="font-size: 2rem;">
                    <i class="bi bi-hand-thumbs-down"></i>
                </div>
                <h3 class="mb-1">{{ \App\Models\Ulasan::where('rating', '<=', 2)->count() }}</h3>
                <p class="text-muted mb-0 small">Rating Rendah (1-2)</p>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Data -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bi bi-star"></i> Data Ulasan Buku</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th width="60">No</th>
                        <th>User</th>
                        <th>Buku</th>
                        <th width="150">Rating</th>
                        <th>Ulasan</th>
                        <th width="140">Tanggal</th>
                        <th width="100" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ulasans as $index => $ulasan)
                    <tr>
                        <td>{{ $ulasans->firstItem() + $index }}</td>
                        <td>
                            <strong>{{ $ulasan->user->name }}</strong><br>
                            <small class="text-muted">{{ $ulasan->user->email }}</small>
                        </td>
                        <td>
                            <strong>{{ $ulasan->buku->judul }}</strong><br>
                            <small class="text-muted">{{ $ulasan->buku->penulis }}</small>
                        </td>
                        <td>
                            <div class="text-warning">
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= $ulasan->rating)
                                        <i class="bi bi-star-fill"></i>
                                    @else
                                        <i class="bi bi-star"></i>
                                    @endif
                                @endfor
                            </div>
                            <small class="text-muted">({{ $ulasan->rating }}/5)</small>
                        </td>
                        <td>
                            @if($ulasan->ulasan)
                                <div style="max-width: 300px;">
                                    {{ Str::limit($ulasan->ulasan, 100) }}
                                </div>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>{{ $ulasan->created_at->format('d/m/Y H:i') }}</td>
                        <td class="text-center">
                            <form action="{{ route('admin.ulasan.destroy', $ulasan->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus ulasan ini?')">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4">
                            <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                            <p class="text-muted mt-2">Belum ada ulasan</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="mt-3">
            {{ $ulasans->links() }}
        </div>
    </div>
</div>

@endsection
