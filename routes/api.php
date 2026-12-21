<?php

use App\Http\Controllers\Api\AvailabilityController;
use Illuminate\Support\Facades\Route;

Route::middleware('throttle:60,1')->get('/availability', AvailabilityController::class)
    ->name('api.availability');