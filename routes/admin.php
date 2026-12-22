<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PackageController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\PortfolioController;
use App\Http\Controllers\Admin\ScheduleController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->group(function () {

    // ---- Login (hanya tamu) ----
    Route::middleware('guest')->group(function () {
        Route::get('login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('login', [AuthController::class, 'login'])
            ->middleware('throttle:5,1')->name('login.submit');
    });

    // ---- Area admin (login + role admin) ----
    Route::middleware(['auth', 'admin'])->group(function () {
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');

        Route::get('/', DashboardController::class)->name('dashboard');

        // Pesanan
        Route::get('pesanan', [BookingController::class, 'index'])->name('bookings.index');
        Route::get('pesanan/{booking}', [BookingController::class, 'show'])->name('bookings.show');
        Route::get('pesanan/{booking}/slots', [BookingController::class, 'slots'])->name('bookings.slots');
        Route::post('pesanan/{booking}/approve', [BookingController::class, 'approve'])->name('bookings.approve');
        Route::post('pesanan/{booking}/reject', [BookingController::class, 'reject'])->name('bookings.reject');
        Route::post('pesanan/{booking}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');
        Route::post('pesanan/{booking}/complete', [BookingController::class, 'complete'])->name('bookings.complete');
        Route::post('pesanan/{booking}/reschedule', [BookingController::class, 'reschedule'])->name('bookings.reschedule');

        // Pembayaran
        Route::patch('pembayaran/{payment}', [PaymentController::class, 'update'])->name('payments.update');

        // Jadwal & blokir
        Route::get('jadwal', [ScheduleController::class, 'index'])->name('schedule.index');
        Route::post('jadwal/blokir', [ScheduleController::class, 'store'])->name('schedule.blocks.store');
        Route::delete('jadwal/blokir/{block}', [ScheduleController::class, 'destroy'])->name('schedule.blocks.destroy');

        // CRUD paket & portofolio
        Route::patch('paket/{package}/toggle', [PackageController::class, 'toggle'])->name('paket.toggle');
        Route::resource('paket', PackageController::class)
            ->parameters(['paket' => 'package'])->except('show');

        Route::resource('portofolio', PortfolioController::class)
            ->parameters(['portofolio' => 'portfolio'])->except('show');
    });
});