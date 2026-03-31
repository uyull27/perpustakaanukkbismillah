@extends('admin.layout')

@section('title', 'Edit User')

@section('content')

<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="bi bi-pencil-square"></i> Edit Data User</h5>
    </div>
    <div class="card-body">
        <a href="{{ route('admin.user.index') }}" class="btn btn-secondary mb-4">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>

        <form action="{{ route('admin.user.update', $user->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row">
                {{-- Foto Profil --}}
                <div class="col-12 mb-4 text-center">
                    <img id="previewFoto"
                        src="{{ $user->foto ? asset('storage/'.$user->foto) : 'https://ui-avatars.com/api/?name='.urlencode($user->name).'&background=667eea&color=fff&size=100' }}"
                        class="rounded-circle border border-3 mb-2"
                        style="width:100px;height:100px;object-fit:cover;border-color:#667eea !important;">
                    <div>
                        <label for="fotoInput" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-camera"></i> Ganti Foto
                        </label>
                        <input type="file" id="fotoInput" name="foto" accept="image/*" class="d-none">
                        <small class="d-block text-muted mt-1">JPG, PNG max 2MB (kosongkan jika tidak diubah)</small>
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" value="{{ $user->name }}" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control" value="{{ $user->email }}" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">No Telepon</label>
                    <input type="text" name="no_telepon" class="form-control" value="{{ $user->no_telepon }}" placeholder="08xxxxxxxxxx">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Role <span class="text-danger">*</span></label>
                    <select name="role" class="form-select" required>
                        <option value="user"    {{ $user->role == 'user'    ? 'selected' : '' }}>User</option>
                        <option value="petugas" {{ $user->role == 'petugas' ? 'selected' : '' }}>Petugas</option>
                        <option value="admin"   {{ $user->role == 'admin'   ? 'selected' : '' }}>Admin</option>
                    </select>
                </div>

                <div class="col-12 mb-3">
                    <label class="form-label">Password Baru</label>
                    <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak ingin mengubah password">
                    <small class="text-muted">Kosongkan jika tidak ingin mengubah password</small>
                </div>
            </div>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Update User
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
