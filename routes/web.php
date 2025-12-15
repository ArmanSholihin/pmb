<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WilayahController;
use App\Http\Controllers\FakultasController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\CalonMahasiswaController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('home');
})->name('home');

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    // Update profile
    Route::patch('/profile/update', [ProfileController::class, 'update'])->name('profile.update');

// Pendaftaran calon mahasiswa
    Route::get('/pendaftaran', [PendaftaranController::class, 'create'])->name('calon_mahasiswa.register');
    Route::post('/pendaftaran', [CalonMahasiswaController::class, 'store'])->name('calon_mahasiswa.store');

    // Pembayaran
    Route::get('/pembayaran/{id}', [PembayaranController::class, 'checkout'])->name('pembayaran.checkout');
    Route::post('/pembayaran/pay/{id}', [PembayaranController::class, 'pay'])->name('pembayaran.pay');
    Route::post('/pembayaran/upload/{id}', [PembayaranController::class, 'uploadBukti'])->name('pembayaran.upload');

    // Wilayah
    Route::get('/wilayah/provinsi', [WilayahController::class, 'getProvinsi']);
    Route::get('/wilayah/kabupaten/{provinsi_id}', [WilayahController::class, 'getKabupaten']);
    Route::get('/wilayah/kecamatan/{kabupaten_id}', [WilayahController::class, 'getKecamatan']);
    Route::get('/wilayah/kelurahan/{kecamatan_id}', [WilayahController::class, 'getKelurahan']);


    Route::get('/fakultas/{id}/prodi', [FakultasController::class, 'getProdi']);


    /*
    |--------------------------------------------------------------------------
    | User Dashboard
    |--------------------------------------------------------------------------
    */
   Route::get('/dashboard-user', [App\Http\Controllers\PembayaranController::class, 'userDashboard'])
        ->name('user.dashboard');
});

require __DIR__.'/auth.php';
