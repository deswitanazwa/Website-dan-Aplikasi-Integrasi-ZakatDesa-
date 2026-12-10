<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MustahikController;
use App\Http\Controllers\MuzakkiController;
use App\Http\Controllers\PenyaluranController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\SumberBantuanController;
use App\Http\Controllers\RiwayatController;
use App\Http\Controllers\WargaController;
use App\Http\Controllers\BantuanController;
use App\Http\Controllers\user\DashboardController as UserDashboardController;
use App\Http\Controllers\user\RiwayatController as UserRiwayatController;
use App\Http\Controllers\user\WargaController as UserWargaController; 
use App\Http\Controllers\Api\UserPortalApiController;

Route::get('/', function () {
    if (! auth()->check()) {
        return redirect()->route('login');
    }

    return strtolower(trim((string) auth()->user()->role)) === 'operator'
        ? redirect()->route('operator.dashboard')
        : redirect()->route('user.dashboard');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'role:operator'])
    ->prefix('operator')
    ->name('operator.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('sumber_bantuan', SumberBantuanController::class);
        Route::resource('warga', WargaController::class);
        Route::resource('penerima_bantuan', MustahikController::class);
        Route::resource('muzakki', MuzakkiController::class);
        Route::resource('penyaluran', PenyaluranController::class);
        Route::resource('riwayat', RiwayatController::class);
        Route::resource('bantuan', BantuanController::class);
        Route::get('/reports', [LaporanController::class, 'index'])->name('reports.index');
    });

    Route::middleware(['auth', 'role:user'])
    ->prefix('user')
    ->name('user.')
    ->group(function () {
        Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');
        Route::get('/riwayat', [UserRiwayatController::class, 'index'])->name('riwayat.index');
        Route::get('/profil', [UserWargaController::class, 'edit'])->name('profil.edit');
        Route::put('/profil', [UserWargaController::class, 'update'])->name('profil.update');
        Route::post('/chatbot', [UserPortalApiController::class, 'chatbot']);
    });
