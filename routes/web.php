<?php

use App\Http\Controllers\ResepObatController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TeknisiController;
use App\Http\Controllers\PromoControllerr;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PoliController;
use App\Http\Controllers\PendaftaranPasienController;
use App\Http\Controllers\PemeriksaanDokterController;
use App\Http\Controllers\PemeriksaanLaboratoriumController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\RekamMedisController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\PromoController;

Route::get('/', function () {
    return view('frontend');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});


Route::middleware(['auth'])->group(function () {
    Route::resource('teknisi', TeknisiController::class);
     Route::resource('promo', PromoController::class);
    Route::resource('layanan', LayananController::class);
    Route::resource('produk', ProdukController::class);
    Route::resource('karyawan', KaryawanController::class);
    Route::resource('pelanggan', PelangganController::class);
    Route::resource('pasien', PasienController::class);
    Route::resource('poli', PoliController::class);
    
    Route::resource('pendaftaranpasien', PendaftaranPasienController::class);
    Route::resource('pemeriksaandokter', PemeriksaanDokterController::class);
    Route::resource('resepobat', ResepObatController::class);
    Route::resource('pemeriksaanlaboratorium', PemeriksaanLaboratoriumController::class);
    Route::resource('pembayaran', PembayaranController::class);
    Route::resource('rekammedis', RekamMedisController::class);

   

});