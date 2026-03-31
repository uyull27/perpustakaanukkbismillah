<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard User - Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .nav-link {
            color: rgba(255,255,255,0.8);
            transition: all 0.3s;
            padding: 12px 20px;
            margin: 5px 0;
            border-radius: 8px;
        }
        .nav-link:hover, .nav-link.active {
            color: white;
            background: rgba(255,255,255,0.2);
        }
        .card {
            border: none;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            border-radius: 10px;
        }
        .stat-card {
            border-left: 4px solid;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-2 sidebar p-0">
                <div class="p-3 text-white">
                    <h4><i class="bi bi-book"></i> Perpustakaan</h4>
                    <small>Dashboard User</small>
                    <hr class="text-white">
                    <div class="mb-3 d-flex align-items-center gap-2">
                        <img src="{{ auth()->user()->foto ? asset('storage/'.auth()->user()->foto) : 'https://ui-avatars.com/api/?name='.urlencode(auth()->user()->name).'&background=ffffff&color=667eea&size=40' }}"
                            class="rounded-circle" style="width:40px;height:40px;object-fit:cover;border:2px solid rgba(255,255,255,0.5);">
                        <div>
                            <small class="d-block fw-semibold">{{ auth()->user()->name }}</small>
                            <small class="text-white-50" style="font-size:11px;">{{ auth()->user()->email }}</small>
                        </div>
                    </div>
                </div>
                <nav class="nav flex-column px-3">
                    <a class="nav-link {{ request()->routeIs('user.dashboard') ? 'active' : '' }}" href="{{ route('user.dashboard') }}">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                    <a class="nav-link {{ request()->routeIs('user.buku.index') ? 'active' : '' }}" href="{{ route('user.buku.index') }}">
                        <i class="bi bi-bookmark-plus"></i> Pinjam Buku
                    </a>
                    <a class="nav-link {{ request()->routeIs('user.peminjaman') ? 'active' : '' }}" href="{{ route('user.peminjaman') }}">
                        <i class="bi bi-clock-history"></i> Riwayat Peminjaman
                    </a>
                    <a class="nav-link {{ request()->routeIs('user.pengembalian') ? 'active' : '' }}" href="{{ route('user.pengembalian') }}">
                        <i class="bi bi-arrow-return-left"></i> Riwayat Pengembalian
                    </a>
                    <a class="nav-link {{ request()->routeIs('user.ulasan') ? 'active' : '' }}" href="{{ route('user.ulasan') }}">
                        <i class="bi bi-star"></i> Ulasan Buku
                    </a>
                    <a class="nav-link {{ request()->routeIs('user.profil') ? 'active' : '' }}" href="{{ route('user.profil') }}">
                        <i class="bi bi-person-circle"></i> Profil Saya
                        @if(!auth()->user()->no_telepon)
                            <span class="badge bg-warning text-dark ms-1">!</span>
                        @endif
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="m-0">
                        @csrf
                        <button type="submit" class="nav-link border-0 bg-transparent w-100 text-start">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </button>
                    </form>
                </nav>
            </div>

            <div class="col-md-10 p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2>@yield('title')</h2>
                    <div>
                        <span class="text-muted">{{ now()->format('d F Y') }}</span>
                    </div>
                </div>

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
