<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'kitchen'], function (): void {
    Route::get('cook', [\App\Http\Controllers\ApiKitchen\KitchenController::class, 'index']);
    Route::post('cook/{id}/finish', [\App\Http\Controllers\ApiKitchen\KitchenController::class, 'finish']);
    Route::post('cook-item/{item}/start', [\App\Http\Controllers\ApiKitchen\KitchenItemController::class, 'start']);
    Route::post('cook-item/{item}/finish', [\App\Http\Controllers\ApiKitchen\KitchenItemController::class, 'finish']);
    Route::get('assembler', [\App\Http\Controllers\ApiKitchen\AssemblerController::class, 'index']);
    Route::post('assembler/{id}/finish', [\App\Http\Controllers\ApiKitchen\AssemblerController::class, 'finish']);
    Route::post('assembler-item/{item}/finish', [\App\Http\Controllers\ApiKitchen\AssemblerItemController::class, 'finish']);
});
