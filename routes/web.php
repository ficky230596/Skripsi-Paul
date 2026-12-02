<?php

use App\Http\Controllers\AssetController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/inventaris', [AssetController::class, 'index'])->name('assets.index');
    Route::get('/peminjaman', [LoanController::class, 'index'])->name('loans.index');
    Route::get('/peminjaman/buat', [LoanController::class, 'create'])->middleware('role:admin,petugas,pegawai')->name('loans.create');
    Route::post('/peminjaman', [LoanController::class, 'store'])->middleware('role:admin,petugas,pegawai')->name('loans.store');

    Route::middleware('role:admin,petugas')->group(function () {
        Route::get('/kategori', [CategoryController::class, 'index'])->name('categories.index');
        Route::post('/kategori', [CategoryController::class, 'store'])->name('categories.store');
        Route::put('/kategori/{category}', [CategoryController::class, 'update'])->name('categories.update');
        Route::delete('/kategori/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

        Route::get('/lokasi', [LocationController::class, 'index'])->name('locations.index');
        Route::post('/lokasi', [LocationController::class, 'store'])->name('locations.store');
        Route::put('/lokasi/{location}', [LocationController::class, 'update'])->name('locations.update');
        Route::delete('/lokasi/{location}', [LocationController::class, 'destroy'])->name('locations.destroy');

        Route::get('/inventaris/tambah', [AssetController::class, 'create'])->name('assets.create');
        Route::post('/inventaris', [AssetController::class, 'store'])->name('assets.store');
        Route::get('/inventaris/{asset}/edit', [AssetController::class, 'edit'])->name('assets.edit');
        Route::put('/inventaris/{asset}', [AssetController::class, 'update'])->name('assets.update');
        Route::delete('/inventaris/{asset}', [AssetController::class, 'destroy'])->name('assets.destroy');

        Route::get('/transaksi', [TransactionController::class, 'index'])->name('transactions.index');
        Route::get('/transaksi/tambah', [TransactionController::class, 'create'])->name('transactions.create');
        Route::post('/transaksi', [TransactionController::class, 'store'])->name('transactions.store');

        Route::patch('/peminjaman/{loan}/setujui', [LoanController::class, 'approve'])->name('loans.approve');
        Route::patch('/peminjaman/{loan}/serahkan', [LoanController::class, 'handover'])->name('loans.handover');
        Route::patch('/peminjaman/{loan}/kembalikan', [LoanController::class, 'returnItem'])->name('loans.return');
        Route::patch('/peminjaman/{loan}/tolak', [LoanController::class, 'reject'])->name('loans.reject');
    });

    Route::get('/laporan', [ReportController::class, 'index'])->middleware('role:admin,pimpinan')->name('reports.index');

    Route::middleware('role:admin')->group(function () {
        Route::resource('pengguna', UserController::class)->parameters(['pengguna' => 'user'])->names('users')->except(['show']);
    });
});
