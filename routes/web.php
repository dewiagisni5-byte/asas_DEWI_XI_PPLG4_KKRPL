<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HalamanController;
use App\Http\Controllers\GuruController;
use App\Models\Guru;

// LOGIN DAN LOGOUT
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('proses_login');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// HALAMAN UMUM: TAMU DAN ADMIN
Route::get('/', [HalamanController::class, 'home'])->name('home');

Route::get('/data-guru', [HalamanController::class, 'dataGuru'])
    ->name('data-guru');

Route::get('/detail-guru/{id}', [HalamanController::class, 'detailGuru'])
    ->name('detail-guru');

Route::get('/profil', [HalamanController::class, 'profil'])
    ->name('profil');

// HALAMAN KHUSUS ADMIN
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', function () {
        abort_unless(auth()->user()->role === 'admin', 403);

        $jumlahGuru = Guru::count();

        return view('admin.dashboard', compact('jumlahGuru'));
    })->name('dashboard');

    Route::resource('/guru', GuruController::class);

    Route::get('/profil/edit', [HalamanController::class, 'editProfil'])->name('profil.edit');
    Route::put('/profil', [HalamanController::class, 'updateProfil'])->name('profil.update');
});