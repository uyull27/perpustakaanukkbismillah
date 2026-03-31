@extends('admin.layout')

@section('title', 'Edit Buku')

@section('content')

<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="bi bi-pencil-square"></i> Edit Data Buku</h5>
    </div>
    <div class="card-body">
        <a href="{{ route('admin.buku.index') }}" class="btn btn-secondary mb-4">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>

        <form action="{{ route('admin.buku.update', $buku->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Judul Buku <span class="text-danger">*</span></label>
                    <input type="text" name="judul" class="form-control" value="{{ $buku->judul }}" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Penulis <span class="text-danger">*</span></label>
                    <input type="text" name="penulis" class="form-control" value="{{ $buku->penulis }}" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Penerbit <span class="text-danger">*</span></label>
                    <input type="text" name="penerbit" class="form-control" value="{{ $buku->penerbit }}" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Tahun Terbit <span class="text-danger">*</span></label>
                    <input type="number" name="tahun_terbit" class="form-control" value="{{ $buku->tahun_terbit }}" required min="1900" max="2100">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Stok <span class="text-danger">*</span></label>
                    <input type="number" name="stok" class="form-control" value="{{ $buku->stok }}" required min="0">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Kategori <span class="text-danger">*</span></label>
                    <select name="kategori_id" class="form-select" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($kategori as $item)
                            <option value="{{ $item->id }}" {{ $buku->kategori_id == $item->id ? 'selected' : '' }}>
                                {{ $item->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 mb-3">
                    <label class="form-label">Cover Buku</label>
                    
                    @if($buku->cover)
                        <div class="mb-3">
                            <p class="text-muted mb-2">Cover saat ini:</p>
                            <img src="{{ asset('storage/'.$buku->cover) }}" 
                                 style="max-width: 200px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.15);"
                                 id="currentCover">
                        </div>
                    @endif

                    <input type="file" name="cover" class="form-control" accept="image/*" id="coverInput">
                    <small class="text-muted">Format: JPG, PNG, JPEG (Max: 2MB) - Kosongkan jika tidak ingin mengubah cover</small>
                    
                    <div id="coverPreview" class="mt-3" style="display: none;">
                        <p class="text-muted mb-2">Preview cover baru:</p>
                        <img id="previewImage" src="" style="max-width: 200px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.15);">
                    </div>
                </div>
            </div>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Update Buku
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
            @if($buku->cover)
            document.getElementById('currentCover').style.opacity = '0.5';
            @endif
        }
        reader.readAsDataURL(file);
    }
});
</script>

@endsection
