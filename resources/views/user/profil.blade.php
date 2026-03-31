@extends('user.layout')

@section('title', 'Profil Saya')

@section('content')

@if(session('warning'))
    <div class="alert alert-warning alert-dismissible fade show">
        <i class="bi bi-exclamation-triangle"></i> {{ session('warning') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(!auth()->user()->no_telepon)
    <div class="alert alert-info">
        <i class="bi bi-info-circle"></i> Lengkapi biodata Anda terlebih dahulu untuk bisa meminjam buku.
    </div>
@endif

<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card">
            <div class="card-header text-white border-0" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <h5 class="mb-0"><i class="bi bi-person-circle"></i> Biodata Saya</h5>
            </div>
            <div class="card-body p-4">

                @if($errors->any())
                    <div class="alert alert-danger">
                        @foreach($errors->all() as $error)
                            <div><i class="bi bi-x-circle"></i> {{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('user.profil.update') }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    {{-- Foto Profil --}}
                    <div class="text-center mb-4">
                        <div class="position-relative d-inline-block">
                            <img id="previewFoto"
                                src="{{ $user->foto ? asset('storage/'.$user->foto) : 'https://ui-avatars.com/api/?name='.urlencode($user->name).'&background=667eea&color=fff&size=120' }}"
                                class="rounded-circle border border-3"
                                style="width:120px;height:120px;object-fit:cover;border-color:#667eea !important;">
                            <label for="fotoInput" class="position-absolute bottom-0 end-0 btn btn-sm btn-primary rounded-circle p-1" style="cursor:pointer;width:32px;height:32px;background:linear-gradient(135deg,#667eea,#764ba2);border:none;">
                                <i class="bi bi-camera-fill" style="font-size:14px;"></i>
                            </label>
                        </div>
                        <input type="file" id="fotoInput" name="foto" accept="image/*" class="d-none">
                        <p class="text-muted small mt-2">Klik ikon kamera untuk ganti foto</p>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control"
                            value="{{ old('name', $user->name) }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" class="form-control" value="{{ $user->email }}" disabled>
                        <small class="text-muted">Email tidak dapat diubah</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">No Telepon <span class="text-danger">*</span></label>
                        <input type="text" name="no_telepon" class="form-control"
                            placeholder="08xxxxxxxxxx"
                            value="{{ old('no_telepon', $user->no_telepon) }}" required>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none;">
                            <i class="bi bi-save"></i> Simpan Biodata
                        </button>
                    </div>
                </form>
            </div>
        </div>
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
