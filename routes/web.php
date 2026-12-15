<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\RaportController;
use App\Http\Middleware\PastikanLogin;
use Illuminate\Support\Facades\Route;

// Halaman Login & Logout
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Halaman Terproteksi (Wajib Login)
Route::middleware([PastikanLogin::class])->group(function () {
    Route::get('/', [RaportController::class, 'index'])->name('raport.index');
    Route::get('/siswa', [RaportController::class, 'siswa'])->name('raport.siswa');
    Route::post('/siswa', [RaportController::class, 'storeSiswa'])->name('raport.siswa.store');
    Route::put('/siswa/{siswa}', [RaportController::class, 'updateSiswa'])->name('raport.siswa.update');
    Route::delete('/siswa/{siswa}', [RaportController::class, 'destroySiswa'])->name('raport.siswa.destroy');
    Route::get('/pengaturan', [RaportController::class, 'pengaturan'])->name('raport.pengaturan');
    Route::put('/pengaturan', [RaportController::class, 'updateSetting'])->name('raport.setting.update');
    Route::get('/nota/{siswa?}', [RaportController::class, 'cetakNota'])->name('raport.nota');
});