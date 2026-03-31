@extends('admin.layout')

@section('title', 'Tambah Petugas')

@section('content')

<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="bi bi-plus-circle"></i> Tambah Petugas Baru</h5>
    </div>
    <div class="card-body">
        <a href="{{ route('admin.petugas.index') }}" class="btn btn-secondary mb-4">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>

        <form action="{{ route('admin.petugas.store') }}" method="POST">
            @csrf

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" required placeholder="Masukkan nama lengkap">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control" required placeholder="contoh@email.com">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">No Telepon</label>
                    <input type="text" name="no_telepon" class="form-control" placeholder="08xxxxxxxxxx">
                </div>
            </div>

            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> Password akan digenerate otomatis dan ditampilkan setelah petugas berhasil ditambahkan.
            </div>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Simpan Petugas
                </button>
                <a href="{{ route('admin.petugas.index') }}" class="btn btn-secondary">
                    <i class="bi bi-x-circle"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>

@endsection