<?php
use App\Http\Controllers\EkstrakurikulerController;

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PembimbingController;
Route::get('/', function () {
    return view('welcome');
});
use App\Http\Controllers\NilaiController;

Route::middleware(['auth', 'role:pembimbing|siswa'])->group(function () {
    Route::resource('nilai', NilaiController::class);
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

use App\Http\Controllers\SiswaController;

Route::middleware(['role:admin'])->group(function () {
    Route::resource('siswa', SiswaController::class);
});

use App\Http\Controllers\PendaftaranController;

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('pendaftaran', PendaftaranController::class);
});

use App\Http\Controllers\JadwalEkskulController;

Route::middleware(['role:admin|siswa|pembimbing'])->group(function () {
    Route::resource('jadwal', JadwalEkskulController::class);
});


use App\Http\Controllers\AbsensiController;

Route::middleware(['role:pembimbing'])->group(function () {
    Route::get('absensi', [AbsensiController::class, 'index'])->name('absensi.index');
    Route::get('absensi/create', [AbsensiController::class, 'create'])->name('absensi.create');
    Route::post('absensi/store-massal', [AbsensiController::class, 'storeMassal'])->name('absensi.storeMassal');


    Route::get('absensi/{id}/edit', [AbsensiController::class, 'edit'])->name('absensi.edit');
    Route::put('absensi/{id}', [AbsensiController::class, 'update'])->name('absensi.update');
    Route::delete('absensi/{id}', [AbsensiController::class, 'destroy'])->name('absensi.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('ekskul', EkstrakurikulerController::class);
    Route::resource('pembimbing', PembimbingController::class);
});
require __DIR__.'/auth.php';
