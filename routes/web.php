<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::post('/booking', [BookingController::class, 'store'])
    ->middleware('throttle:10,1')->name('booking.store');

Route::get('/booking/sukses/{booking:booking_code}', [BookingController::class, 'success'])
    ->name('booking.success');

require __DIR__.'/admin.php';