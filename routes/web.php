<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FormulirController;
use App\Http\Controllers\HistoriController;
use App\Http\Controllers\Admin\PendaftarController;
use App\Http\Middleware\AdminOnly;
use App\Http\Controllers\Admin\DashboardAdminController;
use App\Http\Controllers\PengumumanController;
use App\Http\Controllers\Admin\PengumumanAdminController;
use App\Http\Middleware\PendaftaranTerbuka;
use App\Http\Controllers\Admin\BukaTutupPendaftaranController;
use App\Http\Controllers\BuktiPendaftaranController;
use App\Models\BukaTutupPendaftaran;




Route::get('/', function () {
    return view('beranda', [
        'bukaTutup' => BukaTutupPendaftaran::ambil(),
    ]);
})->name('beranda');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth', 'verified'])->prefix('formulir')->name('formulir.')->group(function () {
    Route::get('/', [FormulirController::class, 'panduan'])->name('panduan');
    Route::get('/isi', [FormulirController::class, 'create'])->middleware(PendaftaranTerbuka::class)->name('isi');
    Route::post('/isi', [FormulirController::class, 'store'])->middleware(PendaftaranTerbuka::class)->name('simpan');
    Route::get('/{pendaftaran}/perbaiki', [FormulirController::class, 'edit'])->name('perbaiki');
    Route::put('/{pendaftaran}/perbaiki', [FormulirController::class, 'update'])->name('perbarui');
});

Route::get('/histori', [HistoriController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('histori.index');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::middleware(['auth', 'verified', AdminOnly::class])
    ->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [DashboardAdminController::class, 'index'])->name('dashboard');
        Route::get('/pendaftar', [PendaftarController::class, 'index'])->name('pendaftar.index');
        Route::get('/pendaftar/rekap', [PendaftarController::class, 'rekap'])->name('pendaftar.rekap');
        Route::get('/pendaftar/{pendaftaran}', [PendaftarController::class, 'show'])->name('pendaftar.show');
        Route::post('/pendaftar/{pendaftaran}/keputusan', [PendaftarController::class, 'keputusan'])->name('pendaftar.keputusan');
        Route::get('/pendaftar/{pendaftaran}/berkas/{jenis}', [PendaftarController::class, 'berkas'])->name('pendaftar.berkas');
        Route::get('/pengumuman', [PengumumanAdminController::class, 'index'])->name('pengumuman.index');
        Route::get('/pengumuman/buat', [PengumumanAdminController::class, 'create'])->name('pengumuman.create');
        Route::post('/pengumuman', [PengumumanAdminController::class, 'store'])->name('pengumuman.store');
        Route::get('/pengumuman/{pengumuman}/edit', [PengumumanAdminController::class, 'edit'])->name('pengumuman.edit');
        Route::put('/pengumuman/{pengumuman}', [PengumumanAdminController::class, 'update'])->name('pengumuman.update');
        Route::delete('/pengumuman/{pengumuman}', [PengumumanAdminController::class, 'destroy'])->name('pengumuman.destroy');
        Route::post('/buka-tutup-pendaftaran', [BukaTutupPendaftaranController::class, 'simpan'])->name('bukatutup.simpan');
        });

Route::post('/notifikasi/dibaca', [DashboardController::class, 'tandaiDibaca'])
    ->middleware(['auth', 'verified'])
    ->name('notifikasi.dibaca');    

Route::get('/pengumuman', [PengumumanController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('pengumuman.index');

Route::middleware(['auth', 'verified'])->prefix('bukti')->name('bukti.')->group(function () {
    Route::get('/{pendaftaran}', [BuktiPendaftaranController::class, 'tampil'])->name('tampil');
    Route::get('/{pendaftaran}/pdf', [BuktiPendaftaranController::class, 'unduh'])->name('unduh');
});   