@extends('admin.layout')

@section('title', 'Tambah User')

@section('content')

<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="bi bi-plus-circle"></i> Tambah User Baru</h5>
    </div>
    <div class="card-body">
        <a href="{{ route('admin.user.index') }}" class="btn btn-secondary mb-4">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>

        <form action="{{ route('admin.user.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row">
                {{-- Foto Profil --}}
                <div class="col-12 mb-4 text-center">
                    <img id="previewFoto"
                        src="https://ui-avatars.com/api/?name=User&background=667eea&color=fff&size=100"
                        class="rounded-circle border border-3 mb-2"
                        style="width:100px;height:100px;object-fit:cover;border-color:#667eea !important;">
                    <div>
                        <label for="fotoInput" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-camera"></i> Upload Foto
                        </label>
                        <input type="file" id="fotoInput" name="foto" accept="image/*" class="d-none">
                        <small class="d-block text-muted mt-1">JPG, PNG max 2MB (opsional)</small>
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" required placeholder="Masukkan nama lengkap">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control" required placeholder="contoh@email.com">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Password <span class="text-danger">*</span></label>
                    <input type="password" name="password" class="form-control" required placeholder="Minimal 6 karakter">
                    <small class="text-muted">Password minimal 6 karakter</small>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">No Telepon</label>
                    <input type="text" name="no_telepon" class="form-control" placeholder="08xxxxxxxxxx">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Role <span class="text-danger">*</span></label>
                    <select name="role" class="form-select" required>
                        <option value="">-- Pilih Role --</option>
                        <option value="user">User</option>
                        <option value="petugas">Petugas</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
            </div>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Simpan User
                </button>
                <a href="{{ route('admin.user.index') }}" class="btn btn-secondary">
                    <i class="bi bi-x-circle"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('fotoInput').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = e => document.getElementById('previewFoto').src = e.target.result;
        reader.readAsDataURL(file);
    }
});
</script>

@endsection
