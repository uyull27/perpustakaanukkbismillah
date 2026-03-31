@extends('user.layout')

@section('title', 'Pinjam Buku')

@section('content')

<div class="row">
    @forelse($bukus as $buku)
    <div class="col-md-3 mb-4">
        <div class="card h-100">
            @if($buku->cover)
                <img src="{{ asset('storage/' . $buku->cover) }}" class="card-img-top" alt="{{ $buku->judul }}" style="height: 220px; object-fit: cover;">
            @else
                <div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="height: 220px;">
                    <i class="bi bi-book" style="font-size: 4rem;"></i>
                </div>
            @endif
            <div class="card-body d-flex flex-column">
                <h6 class="card-title">{{ $buku->judul }}</h6>
                <p class="card-text text-muted small mb-2">
                    <i class="bi bi-person"></i> {{ $buku->penulis }}<br>
                    <i class="bi bi-building"></i> {{ $buku->penerbit }}<br>
                    <i class="bi bi-calendar"></i> {{ $buku->tahun_terbit }}
                </p>
                <div class="mb-2">
                    <span class="badge bg-secondary">{{ $buku->kategori->nama_kategori ?? '-' }}</span>
                    <span class="badge bg-success">Stok: {{ $buku->stok }}</span>
                </div>
                <button type="button" class="btn btn-primary btn-sm w-100 mt-auto"
                    data-bs-toggle="modal"
                    data-bs-target="#modalPinjam"
                    data-buku-id="{{ $buku->id }}"
                    data-buku-judul="{{ $buku->judul }}"
                    data-buku-penulis="{{ $buku->penulis }}">
                    <i class="bi bi-bookmark-plus"></i> Pinjam Buku
                </button>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="alert alert-info">
            <i class="bi bi-info-circle"></i> Tidak ada buku yang tersedia saat ini
        </div>
    </div>
    @endforelse
</div>

<div class="mt-4">
    {{ $bukus->links() }}
</div>

<!-- Modal Form Peminjaman -->
<div class="modal fade" id="modalPinjam" tabindex="-1" aria-labelledby="modalPinjamLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header text-white border-0" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <h5 class="modal-title" id="modalPinjamLabel">
                    <i class="bi bi-bookmark-plus"></i> Form Peminjaman Buku
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <form id="formPinjam" method="POST" action="">
                @csrf
                <div class="modal-body p-4">

                    <!-- Info Buku -->
                    <div class="alert alert-light border mb-3 p-3">
                        <small class="text-muted d-block mb-1">Buku yang dipinjam:</small>
                        <strong id="infoBukuJudul"></strong><br>
                        <small class="text-muted" id="infoBukuPenulis"></small>
                    </div>

                    <!-- Nama Peminjam -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Peminjam <span class="text-danger">*</span></label>
                        <input type="text" name="nama_peminjam" class="form-control"
                            value="{{ auth()->user()->name }}" required>
                    </div>

                    <!-- No Telepon -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">No Telepon <span class="text-danger">*</span></label>
                        <input type="text" name="no_telepon" class="form-control"
                            placeholder="08xxxxxxxxxx"
                            value="{{ auth()->user()->no_telepon }}" required>
                    </div>

                    <!-- Tanggal Kembali -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tanggal Kembali <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_kembali" class="form-control"
                            min="{{ now()->addDay()->format('Y-m-d') }}"
                            value="{{ now()->addDays(7)->format('Y-m-d') }}" required>
                        <small class="text-muted">Default 7 hari dari sekarang</small>
                    </div>

                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary px-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none;">
                        <i class="bi bi-send"></i> Ajukan Peminjaman
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const modalPinjam = document.getElementById('modalPinjam');
    modalPinjam.addEventListener('show.bs.modal', function (e) {
        const btn = e.relatedTarget;
        const bukuId    = btn.getAttribute('data-buku-id');
        const bukuJudul = btn.getAttribute('data-buku-judul');
        const bukuPenulis = btn.getAttribute('data-buku-penulis');

        document.getElementById('infoBukuJudul').textContent   = bukuJudul;
        document.getElementById('infoBukuPenulis').textContent = bukuPenulis;
        document.getElementById('formPinjam').action = `/user/buku/${bukuId}/pinjam`;
    });
</script>

@endsection
