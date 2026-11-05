<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChangeLogController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Redirect root to dashboard
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Authentication
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Service Catalogue (Layanan)
Route::prefix('layanan')->name('services.')->group(function () {
    Route::get('/', [ServiceController::class, 'index'])->name('index');
    Route::get('/tambah', [ServiceController::class, 'create'])->name('create');
    Route::post('/', [ServiceController::class, 'store'])->name('store');
    Route::get('/{id}', [ServiceController::class, 'show'])->name('show');
    Route::get('/{id}/edit', [ServiceController::class, 'edit'])->name('edit');
    Route::match(['put', 'post'], '/{id}/update', [ServiceController::class, 'update'])->name('update');
    Route::match(['delete', 'post'], '/{id}/hapus', [ServiceController::class, 'destroy'])->name('destroy');
});

// Change Logs (Riwayat Perubahan)
Route::get('/riwayat-perubahan', [ChangeLogController::class, 'index'])->name('changelogs.index');

// Users (Pengguna)
Route::prefix('pengguna')->name('users.')->group(function () {
    Route::get('/', [UserController::class, 'index'])->name('index');
    Route::post('/', [UserController::class, 'store'])->name('store');
});
