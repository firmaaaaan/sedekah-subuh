<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DisbursementController;
use App\Http\Controllers\Admin\DonationController as AdminDonationController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\DonationController as PublicDonationController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/laporan-keuangan', [HomeController::class, 'laporan'])->name('laporan.publik');
Route::post('/konfirmasi', [PublicDonationController::class, 'store'])->name('donations.store');
Route::post('/donasi/{donation}/aminkan', [PublicDonationController::class, 'aminkan'])
    ->middleware('throttle:60,1')
    ->name('donations.aminkan');

Route::middleware('guest')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/donations', [AdminDonationController::class, 'index'])->name('donations.index');
    Route::post('/donations', [AdminDonationController::class, 'storeManual'])->name('donations.store');
    Route::post('/donations/{donation}/approve', [AdminDonationController::class, 'approve'])->name('donations.approve');
    Route::post('/donations/{donation}/reject', [AdminDonationController::class, 'reject'])->name('donations.reject');
    Route::delete('/donations/{donation}', [AdminDonationController::class, 'destroy'])->name('donations.destroy');

    Route::get('/disbursements', [DisbursementController::class, 'index'])->name('disbursements.index');
    Route::post('/disbursements', [DisbursementController::class, 'store'])->name('disbursements.store');
    Route::delete('/disbursements/{disbursement}', [DisbursementController::class, 'destroy'])->name('disbursements.destroy');

    Route::get('/settings', [SettingController::class, 'edit'])->name('settings.edit');
    Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');

    Route::get('/laporan', [ReportController::class, 'index'])->name('reports.index');
});
