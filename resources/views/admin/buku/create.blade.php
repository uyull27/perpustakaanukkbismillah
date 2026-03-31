@extends('admin.layout')

@section('title', 'Tambah Buku')

@section('content')

<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="bi bi-plus-circle"></i> Tambah Buku Baru</h5>
    </div>
    <div class="card-body">
        <a href="{{ route('admin.buku.index') }}" class="btn btn-secondary mb-4">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>

        <form action="{{ route('admin.buku.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Judul Buku <span class="text-danger">*</span></label>
                    <input type="text" name="judul" class="form-control" required placeholder="Masukkan judul buku">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Penulis <span class="text-danger">*</span></label>
                    <input type="text" name="penulis" class="form-control" required placeholder="Masukkan nama penulis">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Penerbit <span class="text-danger">*</span></label>
                    <input type="text" name="penerbit" class="form-control" required placeholder="Masukkan nama penerbit">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Tahun Terbit <span class="text-danger">*</span></label>
                    <input type="number" name="tahun_terbit" class="form-control" required placeholder="Contoh: 2024" min="1900" max="2100">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Stok <span class="text-danger">*</span></label>
                    <input type="number" name="stok" class="form-control" required placeholder="Jumlah stok" min="0">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Kategori <span class="text-danger">*</span></label>
                    <select name="kategori_id" class="form-select" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($kategori as $k)
                            <option value="{{ $k->id }}">{{ $k->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 mb-3">
                    <label class="form-label">Cover Buku</label>
                    <input type="file" name="cover" class="form-control" accept="image/*" id="coverInput">
                    <small class="text-muted">Format: JPG, PNG, JPEG (Max: 2MB)</small>
                    <div id="coverPreview" class="mt-3" style="display: none;">
                        <img id="previewImage" src="" style="max-width: 200px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.15);">
                    </div>
                </div>
            </div>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Simpan Buku
                </button>
                <a href="{{ route('admin.buku.index') }}" class="btn btn-secondary">
                    <i class="bi bi-x-circle"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('coverInput').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('previewImage').src = e.target.result;
            document.getElementById('coverPreview').style.display = 'block';
        }
        reader.readAsDataURL(file);
    }
});
</script>

@endsection
