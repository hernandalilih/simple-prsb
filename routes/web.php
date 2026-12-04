<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Sivitas\DashboardController as SivitasDashboardController;

// Halaman login
Route::get('/login', [LoginController::class, 'showLoginForm'])
    ->name('login');

// Proses login
Route::post('/login', [LoginController::class, 'login'])
    ->name('login.process');

// Logout
Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Dashboard umum
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Dashboard Sivitas
    Route::get('/sivitas/dashboard', SivitasDashboardController::class)
        ->middleware('role:sivitas')
        ->name('sivitas.dashboard');

    // Dashboard PME
    Route::get('/pme/dashboard', function () {
        return view('pme.dashboard');
    })->middleware('role:pme')
      ->name('pme.dashboard');

    // Dashboard Verifikator
    Route::get('/verifikator/dashboard', function () {
        return view('verifikator.dashboard');
    })->middleware('role:verifikator')
      ->name('verifikator.dashboard');

    // Dashboard Kapus
    Route::get('/kapus/dashboard', function () {
        return view('kapus.dashboard');
    })->middleware('role:kapus')
      ->name('kapus.dashboard');

    // Pilihan dashboard untuk pengguna multi-role
    Route::get('/pilih-dashboard', function () {
        return view('auth.choose-dashboard');
    })->name('dashboard.choose');

});

// Halaman utama
Route::get('/', function () {
    return redirect()->route('login');
});