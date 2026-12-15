<?php

use App\Http\Controllers\AplikasiMobileController;
use App\Http\Controllers\AplikasiReportController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicAplikasiController;
use Illuminate\Support\Facades\Route;

// Public catalog
Route::get('/', [PublicAplikasiController::class, 'index'])->name('home');
Route::get('/aplikasi/{aplikasi}', [PublicAplikasiController::class, 'show'])->name('aplikasi.show');
Route::get('/aplikasi/{aplikasi}/ikon', [PublicAplikasiController::class, 'icon'])->name('aplikasi.icon');

// Authentication (manual session-based)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.store');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Protected administration panel
Route::middleware('auth')
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', fn () => redirect()->route('admin.aplikasi.index'))->name('home');
        Route::resource('aplikasi', AplikasiMobileController::class)->except(['show']);
        Route::get('/laporan/aplikasi/pdf', [AplikasiReportController::class, 'exportPdf'])->name('aplikasi.pdf');
    });
