<?php

use App\Http\Controllers\LaporanController;
use App\Http\Controllers\SelfController;
use App\Http\Controllers\PelaporanController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// login
Route::get('login', [AuthController::class, 'login'])->name('login');
Route::post('login', [AuthController::class, 'loginProses'])->name('loginProses');

//logout
Route::get('logout', [AuthController::class, 'logout'])->name('logout');

//register
Route::get('register', [AuthController::class, 'register'])->name('register');
Route::post('register', [AuthController::class, 'registerProses'])->name('registerProses');

Route::middleware('cekLogin')->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('laporan-saya', [LaporanController::class, 'laporanSaya'])->name('laporanSaya');

    // user/profilSaya
    Route::get('profilSaya', [SelfController::class, 'profilSaya'])->name('profilSaya');

    //user/laporanSaya
    Route::get('laporan-saya/isi/{id}', [LaporanController::class, 'laporanIsi'])->name('laporanIsi');
    Route::post('laporan-saya/kirim/{id}', [LaporanController::class, 'kirimLaporan'])->name('laporanKirim');

    //INI BUAT ADMIN AJA, ADMIN&USER DIATAS
    Route::middleware('cekLogin')->group(function () {
        // admin/Beranda
        Route::get('laporan/create', [LaporanController::class, 'laporanCreate'])->name('laporanCreate');
        Route::post('laporan/store', [LaporanController::class, 'laporanStore'])->name('laporanStore');
        Route::get('/laporan/edit/{id}', [LaporanController::class, 'laporanEdit'])->name('laporanEdit');
        Route::post('/laporan/update/{id}', [LaporanController::class, 'laporanUpdate'])->name('laporanUpdate');
        Route::post('/laporan/destroy/{id}', [LaporanController::class, 'laporanDestroy'])->name('laporanDestroy');

        // admin/dataAnggota
        Route::get('anggota', [UserController::class, 'anggota'])->name('anggota');
        Route::get('anggota/create', [UserController::class, 'anggotaCreate'])->name('anggotaCreate');
        Route::post('anggota/store', [UserController::class, 'anggotaStore'])->name('anggotaStore');
        Route::get('anggota/edit/{id}', [UserController::class, 'anggotaEdit'])->name('anggotaEdit');
        Route::post('anggota/update/{id}', [UserController::class, 'anggotaUpdate'])->name('anggotaUpdate');
        Route::get('anggota/destroy/{id}', [UserController::class, 'anggotaDestroy'])->name('anggotaDestroy');

        //admin/dataPelaporan    
        Route::get('pelaporan', [PelaporanController::class, 'pelaporan'])->name('pelaporan');
        Route::get('/pelaporan/detail/{id}', [PelaporanController::class, 'pelaporanDetail'])->name('pelaporanDetail');
    });
});
