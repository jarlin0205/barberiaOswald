<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\BotController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('bot')->group(function () {
    Route::post('/login', [BotController::class, 'login']);
    
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/professionals', [BotController::class, 'getProfessionals']);
        Route::get('/services', [BotController::class, 'getServices']);
        Route::get('/availability', [BotController::class, 'getAvailability']);
        Route::post('/appointments', [BotController::class, 'storeAppointment']);
        Route::patch('/appointments/{appointment}', [BotController::class, 'updateAppointment']);
    });
});
