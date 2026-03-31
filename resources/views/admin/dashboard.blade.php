@extends('admin.layout')

@section('title', 'Dashboard')

@section('content')

<style>
    .dashboard-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .dashboard-card {
        background: white;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
        border-left: 4px solid #667eea;
        cursor: pointer;
    }

    .dashboard-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(102, 126, 234, 0.2);
    }

    .dashboard-card h4 {
        margin-bottom: 10px;
        color: #667eea;
        font-size: 1.1rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .dashboard-card p {
        color: #718096;
        font-size: 0.9rem;
        line-height: 1.5;
        margin: 0;
    }

    .dashboard-card i {
        font-size: 1.5rem;
    }
</style>

<div class="dashboard-cards">

    <a href="{{ route('admin.buku.index') }}" style="text-decoration: none;">
        <div class="dashboard-card">
            <h4><i class="bi bi-book"></i> Data Buku</h4>
            <p>Kelola seluruh buku yang tersedia di perpustakaan.</p>
        </div>
    </a>

    <a href="{{ route('admin.kategori.index') }}" style="text-decoration: none;">
        <div class="dashboard-card">
            <h4><i class="bi bi-grid"></i> Data Kategori</h4>
            <p>Atur kategori buku agar lebih terstruktur.</p>
        </div>
    </a>

    <a href="{{ route('admin.user.index') }}" style="text-decoration: none;">
        <div class="dashboard-card">
            <h4><i class="bi bi-people"></i> Data User</h4>
            <p>Lihat dan kelola anggota perpustakaan.</p>
        </div>
    </a>

    <a href="{{ route('admin.petugas.index') }}" style="text-decoration: none;">
        <div class="dashboard-card">
            <h4><i class="bi bi-person-badge"></i> Data Petugas</h4>
            <p>Manajemen akun petugas perpustakaan.</p>
        </div>
    </a>

    <a href="{{ route('admin.peminjaman.index') }}" style="text-decoration: none;">
        <div class="dashboard-card">
            <h4><i class="bi bi-clipboard-check"></i> Data Peminjaman</h4>
            <p>Monitoring buku yang sedang dipinjam.</p>
        </div>
    </a>

    <a href="{{ route('admin.pengembalian.index') }}" style="text-decoration: none;">
        <div class="dashboard-card">
            <h4><i class="bi bi-arrow-return-left"></i> Data Pengembalian</h4>
            <p>Kelola pengembalian dan denda.</p>
        </div>
    </a>

    <a href="{{ route('admin.ulasan.index') }}" style="text-decoration: none;">
        <div class="dashboard-card">
            <h4><i class="bi bi-star"></i> Data Ulasan</h4>
            <p>Lihat ulasan dan rating dari user.</p>
        </div>
    </a>

</div>

@endsection
