<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AlatController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PengembalianController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LogAktivitasController;
use App\Http\Controllers\DendaController;
use App\Http\Controllers\LaporanController;

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/

Route::get('/', [AuthController::class, 'login']);
Route::post('/login-proses', [AuthController::class, 'loginProses']);
Route::get('/logout', [AuthController::class, 'logout']);


/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/
Route::middleware(['role:admin'])->prefix('admin')->group(function () {
    Route::get('/', [DashboardController::class, 'index']);
    Route::get('/log', [LogAktivitasController::class, 'index']);

    Route::resource('user', UserController::class);
    Route::resource('kategori', KategoriController::class);
    Route::resource('denda', DendaController::class);

    Route::resource('alat', AlatController::class);
    Route::get('/alat/unit/{id}/edit',  [AlatController::class, 'detailEdit']);
    Route::put('/alat/unit/{id}',       [AlatController::class, 'detailUpdate']);
    Route::get('/alat/{id}/detail',     [AlatController::class, 'detailIndex']);



    Route::get('/peminjaman', [PeminjamanController::class, 'index']);
    Route::get('/peminjaman/{id}/approve', [PeminjamanController::class, 'approve']);
    Route::get('/peminjaman/{id}/reject', [PeminjamanController::class, 'reject']);
    Route::get('/peminjaman/{id}/edit-tanggal', [PeminjamanController::class, 'editTanggal']);
    Route::put('/peminjaman/{id}/update-tanggal', [PeminjamanController::class, 'updateTanggal']);


    Route::get('/pengembalian', [PengembalianController::class, 'monitor']);
    Route::get('/pengembalian/{id}/konfirmasi', [PengembalianController::class, 'konfirmasiForm']);
    Route::post('/pengembalian/{id}/approve', [PengembalianController::class, 'approve']);
    Route::get('/pengembalian/{id}/reject', [PengembalianController::class, 'reject']);

    Route::get('/laporan', [LaporanController::class, 'index'])->name('admin.laporan.index');
});

/*
|--------------------------------------------------------------------------
| PETUGAS
|--------------------------------------------------------------------------
*/

Route::middleware(['role:petugas'])->prefix('petugas')->group(function () {
    Route::get('/', [DashboardController::class, 'index']);
    Route::get('/peminjaman', [PeminjamanController::class, 'index']);
    Route::get('/peminjaman/{id}/approve', [PeminjamanController::class, 'approve']);
    Route::get('/peminjaman/{id}/reject', [PeminjamanController::class, 'reject']);
    Route::get('/pengembalian', [PengembalianController::class, 'monitor']);
    Route::post('/pengembalian/{id}/approve', [PengembalianController::class, 'approve']);
    Route::get('/pengembalian/{id}/reject', [PengembalianController::class, 'reject']);
    Route::get('/pengembalian/{id}/konfirmasi', [PengembalianController::class, 'konfirmasiForm']);
    Route::get('/peminjaman/{id}/edit-tanggal', [PeminjamanController::class, 'editTanggal']);
    Route::put('/peminjaman/{id}/update-tanggal', [PeminjamanController::class, 'updateTanggal']);
    Route::get('/denda', [DendaController::class, 'petugasIndex']);
    Route::post('/denda/{id}/bayar', [DendaController::class, 'bayar']);
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
});


/*
|--------------------------------------------------------------------------
| PEMINJAM
|--------------------------------------------------------------------------
*/

Route::middleware(['role:peminjam'])->prefix('peminjam')->group(function () {

    Route::get('/', [DashboardController::class, 'index']);

    Route::get('/daftar-alat', [AlatController::class, 'daftarAlat']);
    Route::get('/denda',          [DendaController::class, 'peminjamIndex']);

    Route::get('/pinjam', [PeminjamanController::class, 'create']);
    Route::post('/pinjam', [PeminjamanController::class, 'store']);

    Route::get('/kembalikan', [PengembalianController::class, 'kembalikanList']);
    Route::get('/kembalikan/form', [PengembalianController::class, 'create']);
    Route::post('/kembalikan', [PengembalianController::class, 'store']);
});
