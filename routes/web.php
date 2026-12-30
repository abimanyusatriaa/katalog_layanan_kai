<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChangeLogController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Arahkan halaman utama ke dashboard (middleware auth akan mengarahkan ke login jika belum masuk)
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Halaman Login (hanya untuk tamu / belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

// Halaman yang wajib login
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dapat diakses oleh Admin dan Viewer
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/layanan', [ServiceController::class, 'index'])->name('services.index');
    Route::get('/riwayat-perubahan', [ChangeLogController::class, 'index'])->name('changelogs.index');

    // Hanya dapat diakses oleh Admin
    Route::middleware('role:admin')->group(function () {
        Route::get('/layanan/create', [ServiceController::class, 'create'])->name('services.create');
        Route::post('/layanan', [ServiceController::class, 'store'])->name('services.store');
        Route::get('/layanan/{service}/edit', [ServiceController::class, 'edit'])->name('services.edit');
        Route::match(['put', 'patch'], '/layanan/{service}', [ServiceController::class, 'update'])->name('services.update');
        Route::delete('/layanan/{service}', [ServiceController::class, 'destroy'])->name('services.destroy');

        Route::get('/pengguna', [UserController::class, 'index'])->name('users.index');
        Route::post('/pengguna', [UserController::class, 'store'])->name('users.store');
        Route::match(['put', 'patch'], '/pengguna/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/pengguna/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    });

    // Detail layanan (ditempatkan setelah /layanan/create agar tidak bentrok)
    Route::get('/layanan/{service}', [ServiceController::class, 'show'])->name('services.show');
});
