<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\LaporanController;
use App\Http\Controllers\Web\UserController;

// ─── Landing Page ────────────────────────────────────────────────
Route::get('/', function () {
    return view('welcome');
});

// ─── Auth routes (login, register, dll) ─────────────────────────
Auth::routes(['verify' => false]);

// ─── Semua route butuh login ─────────────────────────────────────
Route::middleware('auth')->name('web.')->group(function () {

    // Dashboard — redirect otomatis sesuai role
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ────────────────────────────────────────────────────────────
    // WARGA — buat & lihat laporan sendiri
    // ────────────────────────────────────────────────────────────
    Route::middleware('role:warga')->prefix('laporan')->name('laporan.')->group(function () {
        Route::get('/',           [LaporanController::class, 'index'])->name('index');
        Route::get('/buat',       [LaporanController::class, 'create'])->name('create');
        Route::post('/',          [LaporanController::class, 'store'])->name('store');
        Route::get('/{laporan}',  [LaporanController::class, 'show'])->name('show');
        Route::get('/{laporan}/edit',   [LaporanController::class, 'edit'])->name('edit');
        Route::put('/{laporan}',        [LaporanController::class, 'update'])->name('update');
        Route::delete('/{laporan}',     [LaporanController::class, 'destroy'])->name('destroy');
    });

    // ────────────────────────────────────────────────────────────
    // PETUGAS — laporan yang di-assign + update status
    // ────────────────────────────────────────────────────────────
    Route::middleware('role:petugas')->prefix('petugas')->name('petugas.')->group(function () {
        Route::get('/laporan',            [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/{laporan}',  [LaporanController::class, 'show'])->name('laporan.show');
        Route::patch('/laporan/{laporan}/status', [LaporanController::class, 'updateStatus'])
            ->name('laporan.update-status');
    });

    // ────────────────────────────────────────────────────────────
    // ADMIN — verifikasi, tolak, assign petugas
    // ────────────────────────────────────────────────────────────
    Route::middleware('role:admin,super_admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/laporan',            [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/{laporan}',  [LaporanController::class, 'show'])->name('laporan.show');
        Route::patch('/laporan/{laporan}/verifikasi', [LaporanController::class, 'verifikasi'])
            ->name('laporan.verifikasi');
        Route::patch('/laporan/{laporan}/tolak',      [LaporanController::class, 'tolak'])
            ->name('laporan.tolak');
        Route::patch('/laporan/{laporan}/assign',     [LaporanController::class, 'assign'])
            ->name('laporan.assign');
    });

    // ────────────────────────────────────────────────────────────
    // SUPER ADMIN — kelola user
    // ────────────────────────────────────────────────────────────
    Route::middleware('role:super_admin')->prefix('superadmin')->name('superadmin.')->group(function () {
        Route::resource('users', UserController::class)->names([
            'index'   => 'users.index',
            'create'  => 'users.create',
            'store'   => 'users.store',
            'edit'    => 'users.edit',
            'update'  => 'users.update',
            'destroy' => 'users.destroy',
        ]);
    });
});
