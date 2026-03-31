@extends('user.layout')

@section('title', 'Ulasan Buku')

@section('content')
<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-star"></i> Berikan Ulasan</h5>
            </div>
            <div class="card-body">
                @forelse($bukuDikembalikan as $peminjaman)
                <div class="border rounded p-3 mb-3">
                    <div class="d-flex">
                        @if($peminjaman->buku->cover)
                            <img src="{{ asset('storage/' . $peminjaman->buku->cover) }}" alt="Cover" width="60" class="rounded me-3">
                        @else
                            <div class="bg-secondary text-white rounded d-flex align-items-center justify-content-center me-3" style="width: 60px; height: 80px;">
                                <i class="bi bi-book"></i>
                            </div>
                        @endif
                        <div class="flex-grow-1">
                            <h6 class="mb-1">{{ $peminjaman->buku->judul }}</h6>
                            <small class="text-muted">{{ $peminjaman->buku->penulis }}</small>
                            
                            <form action="{{ route('user.ulasan.store') }}" method="POST" class="mt-3">
                                @csrf
                                <input type="hidden" name="buku_id" value="{{ $peminjaman->buku->id }}">
                                
                                <div class="mb-2">
                                    <label class="form-label small">Rating:</label>
                                    <div class="rating-stars">
                                        <input type="radio" name="rating" value="5" id="star5-{{ $peminjaman->buku->id }}" required>
                                        <label for="star5-{{ $peminjaman->buku->id }}">★</label>
                                        <input type="radio" name="rating" value="4" id="star4-{{ $peminjaman->buku->id }}">
                                        <label for="star4-{{ $peminjaman->buku->id }}">★</label>
                                        <input type="radio" name="rating" value="3" id="star3-{{ $peminjaman->buku->id }}">
                                        <label for="star3-{{ $peminjaman->buku->id }}">★</label>
                                        <input type="radio" name="rating" value="2" id="star2-{{ $peminjaman->buku->id }}">
                                        <label for="star2-{{ $peminjaman->buku->id }}">★</label>
                                        <input type="radio" name="rating" value="1" id="star1-{{ $peminjaman->buku->id }}">
                                        <label for="star1-{{ $peminjaman->buku->id }}">★</label>
                                    </div>
                                </div>
                                
                                <div class="mb-2">
                                    <textarea name="ulasan" class="form-control form-control-sm" rows="2" placeholder="Tulis ulasan Anda (opsional)"></textarea>
                                </div>
                                
                                <button type="submit" class="btn btn-sm btn-primary">
                                    <i class="bi bi-send"></i> Kirim Ulasan
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @empty
                <div class="text-center py-4">
                    <i class="bi bi-star text-muted" style="font-size: 3rem;"></i>
                    <p class="text-muted mt-2">Belum ada buku yang dapat diulas</p>
                    <small class="text-muted">Kembalikan buku yang Anda pinjam untuk memberikan ulasan</small>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-chat-left-text"></i> Ulasan Saya</h5>
            </div>
            <div class="card-body">
                @forelse($ulasans as $ulasan)
                <div class="border rounded p-3 mb-3">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h6 class="mb-0">{{ $ulasan->buku->judul }}</h6>
                        <div class="text-warning">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= $ulasan->rating)
                                    <i class="bi bi-star-fill"></i>
                                @else
                                    <i class="bi bi-star"></i>
                                @endif
                            @endfor
                        </div>
                    </div>
                    <small class="text-muted">{{ $ulasan->buku->penulis }}</small>
                    @if($ulasan->ulasan)
                        <p class="mt-2 mb-0 small">{{ $ulasan->ulasan }}</p>
                    @endif
                    <small class="text-muted d-block mt-2">{{ $ulasan->created_at->diffForHumans() }}</small>
                </div>
                @empty
                <div class="text-center py-4">
                    <i class="bi bi-chat-left-text text-muted" style="font-size: 3rem;"></i>
                    <p class="text-muted mt-2">Belum ada ulasan</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<style>
.rating-stars {
    display: flex;
    flex-direction: row-reverse;
    justify-content: flex-end;
    gap: 5px;
}

.rating-stars input {
    display: none;
}

.rating-stars label {
    font-size: 1.5rem;
    color: #ddd;
    cursor: pointer;
    transition: color 0.2s;
}

.rating-stars input:checked ~ label,
.rating-stars label:hover,
.rating-stars label:hover ~ label {
    color: #ffc107;
}
</style>
@endsection
