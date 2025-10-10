<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;

Route::post('auth', \App\Http\Controllers\Api\AuthController::class)
    ->middleware(['guest']);

Route::get('car-rental', [\App\Http\Controllers\Api\CarRentalController::class, 'index']);
