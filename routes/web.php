<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProgramController;
use App\Http\Middleware\EnsureAdmin;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Open Donasi – Karang Taruna Kecamatan Bengkalis
|--------------------------------------------------------------------------
| Donatur TIDAK perlu login (website ini bagian dari website induk).
| Hanya panel admin yang memakai login.
*/

// ---- Publik (tanpa login) ----
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/program', [ProgramController::class, 'index'])->name('program.index');
Route::get('/program/{program}', [ProgramController::class, 'show'])->name('program.show');

Route::get('/program/{program}/donasi', [DonationController::class, 'create'])->name('donasi.create');
Route::post('/program/{program}/donasi', [DonationController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('donasi.store');

Route::get('/donasi/{code}/terima-kasih', [DonationController::class, 'success'])->middleware('throttle:30,1')->name('donasi.success');
Route::get('/cek-donasi', [DonationController::class, 'track'])->middleware('throttle:30,1')->name('donasi.track');

// ---- Autentikasi Donatur / Pengguna ----
Route::get('/masuk', [AuthController::class, 'showLogin'])->name('user.login');
Route::post('/masuk', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('user.login.submit');
Route::get('/daftar', [AuthController::class, 'showRegister'])->name('user.register');
Route::post('/daftar', [AuthController::class, 'register'])->middleware('throttle:10,1')->name('user.register.submit');
Route::get('/akun', [AuthController::class, 'account'])->middleware('auth')->name('user.account');
Route::post('/keluar', [AuthController::class, 'logout'])->name('user.logout');

// ---- Admin ----
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [Admin\AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [Admin\AuthController::class, 'login'])->middleware('throttle:5,1');

    Route::middleware(['auth', EnsureAdmin::class])->group(function () {
        Route::post('logout', [Admin\AuthController::class, 'logout'])->name('logout');
        Route::post('lihat-website', [Admin\AuthController::class, 'viewSite'])->name('view-site');

        Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

        Route::get('donasi', [Admin\DonationController::class, 'index'])->name('donasi.index');
        Route::get('donasi/{donation}', [Admin\DonationController::class, 'show'])->name('donasi.show');
        Route::get('donasi/{donation}/bukti', [Admin\DonationController::class, 'proof'])->name('donasi.proof');
        Route::post('donasi/{donation}/verifikasi', [Admin\DonationController::class, 'verify'])->name('donasi.verify');
        Route::post('donasi/{donation}/tolak', [Admin\DonationController::class, 'reject'])->name('donasi.reject');

        Route::resource('program', Admin\ProgramController::class)->except(['show']);

        Route::get('program/{program}/laporan', [Admin\FundReportController::class, 'index'])->name('laporan.index');
        Route::post('program/{program}/laporan', [Admin\FundReportController::class, 'store'])->name('laporan.store');
        Route::post('program/{program}/laporan/{report}/batal', [Admin\FundReportController::class, 'cancel'])->name('laporan.cancel');
        Route::get('program/{program}/laporan/{report}/bukti', [Admin\FundReportController::class, 'proof'])->name('laporan.proof');

        Route::get('rekap', [Admin\RecapController::class, 'index'])->name('rekap');
    });
});

// Middleware `auth` mengarahkan tamu ke route bernama "login".
Route::get('/login', fn () => redirect()->route('admin.login'))->name('login');
