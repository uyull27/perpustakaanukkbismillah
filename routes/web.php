<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\BukuController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\PetugasController;
use App\Http\Controllers\Admin\PeminjamanController as AdminPeminjamanController;
use App\Http\Controllers\Admin\PengembalianController as AdminPengembalianController;
use App\Http\Controllers\Admin\UlasanController as AdminUlasanController;
use App\Http\Controllers\Petugas\DashboardController as PetugasDashboardController;
use App\Http\Controllers\Petugas\BukuController as PetugasBukuController;
use App\Http\Controllers\Petugas\PeminjamanController as PetugasPeminjamanController;
use App\Http\Controllers\User\DashboardController as UserDashboardController;
use App\Http\Controllers\User\PeminjamanController as UserPeminjamanController;
use App\Http\Controllers\User\BukuController as UserBukuController;
use App\Http\Controllers\User\UlasanController;
use App\Http\Controllers\User\ProfilController;

/*
|--------------------------------------------------------------------------
| LANDING
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('landing');
});

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout.get');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

/*
|--------------------------------------------------------------------------
| DASHBOARD BERDASARKAN ROLE
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    // USER
    Route::get('/dashboard', [UserDashboardController::class, 'index'])
        ->middleware('role:user')
        ->name('dashboard');

    // Alias untuk konsistensi
    Route::get('/user/dashboard', [UserDashboardController::class, 'index'])
        ->middleware('role:user')
        ->name('user.dashboard');

    // PETUGAS
    Route::get('/petugas/dashboard', [PetugasDashboardController::class, 'index'])
        ->middleware('role:petugas')
        ->name('petugas.dashboard');

    // ADMIN
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])
        ->middleware('role:admin')
        ->name('admin.dashboard');
});

/*
|--------------------------------------------------------------------------
| ADMIN AREA
|--------------------------------------------------------------------------
*/
Route::prefix('admin')
    ->middleware(['auth','role:admin'])
    ->name('admin.')
    ->group(function () {

        Route::resource('kategori', KategoriController::class);
        Route::resource('buku', BukuController::class);
        Route::resource('user', UserController::class);
        Route::resource('petugas', PetugasController::class);
        
        Route::get('/peminjaman', [AdminPeminjamanController::class, 'index'])->name('peminjaman.index');
        Route::post('/peminjaman/{id}/konfirmasi', [AdminPeminjamanController::class, 'konfirmasiPeminjaman'])->name('peminjaman.konfirmasi');
        Route::post('/peminjaman/{id}/tolak', [AdminPeminjamanController::class, 'tolakPeminjaman'])->name('peminjaman.tolak');
        Route::post('/peminjaman/{id}/konfirmasi-pengembalian', [AdminPeminjamanController::class, 'konfirmasiPengembalian'])->name('peminjaman.konfirmasi_pengembalian');
        
        Route::get('/pengembalian', [AdminPengembalianController::class, 'index'])->name('pengembalian.index');
        
        Route::get('/ulasan', [AdminUlasanController::class, 'index'])->name('ulasan.index');
        Route::delete('/ulasan/{id}', [AdminUlasanController::class, 'destroy'])->name('ulasan.destroy');
});

/*
|--------------------------------------------------------------------------
| PETUGAS AREA
|--------------------------------------------------------------------------
*/
Route::prefix('petugas')
    ->middleware(['auth','role:petugas'])
    ->name('petugas.')
    ->group(function () {
        Route::get('/buku', [PetugasBukuController::class, 'index'])->name('buku.index');
        Route::get('/peminjaman', [PetugasPeminjamanController::class, 'index'])->name('peminjaman.index');
        Route::post('/peminjaman/{id}/konfirmasi', [PetugasPeminjamanController::class, 'konfirmasiPeminjaman'])->name('peminjaman.konfirmasi');
        Route::post('/peminjaman/{id}/tolak', [PetugasPeminjamanController::class, 'tolakPeminjaman'])->name('peminjaman.tolak');
        Route::post('/peminjaman/{id}/konfirmasi-pengembalian', [PetugasPeminjamanController::class, 'konfirmasiPengembalian'])->name('peminjaman.konfirmasi_pengembalian');
        
        Route::get('/pengembalian', [\App\Http\Controllers\Petugas\PengembalianController::class, 'index'])->name('pengembalian.index');
        Route::get('/pengembalian/cetak', [\App\Http\Controllers\Petugas\PengembalianController::class, 'cetak'])->name('pengembalian.cetak');
});

/*
|--------------------------------------------------------------------------
| USER AREA
|--------------------------------------------------------------------------
*/
Route::prefix('user')
    ->middleware(['auth','role:user'])
    ->name('user.')
    ->group(function () {
        Route::get('/buku', [UserBukuController::class, 'index'])->name('buku.index');
        Route::post('/buku/{id}/pinjam', [UserBukuController::class, 'pinjam'])->name('buku.pinjam');
        Route::get('/peminjaman', [UserPeminjamanController::class, 'riwayatPeminjaman'])->name('peminjaman');
        Route::post('/peminjaman/{id}/ajukan-pengembalian', [UserPeminjamanController::class, 'ajukanPengembalian'])->name('peminjaman.ajukan');
        Route::get('/pengembalian', [UserPeminjamanController::class, 'riwayatPengembalian'])->name('pengembalian');
        Route::get('/ulasan', [UlasanController::class, 'index'])->name('ulasan');
        Route::post('/ulasan', [UlasanController::class, 'store'])->name('ulasan.store');
        Route::get('/bukti/{id}/cetak', [UserPeminjamanController::class, 'cetakBukti'])->name('bukti.cetak');
        Route::get('/profil', [ProfilController::class, 'index'])->name('profil');
        Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
});