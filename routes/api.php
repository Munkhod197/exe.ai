<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\MessageController;
use Illuminate\Support\Facades\Route;

// Нээлттэй замууд
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Зөвхөн Token-той хэрэглэгч хандах замууд
Route::group(['middleware' => ['auth:sanctum']], function () {
    Route::get('/messages', [MessageController::class, 'index']);
    Route::post('/messages', [MessageController::class, 'store']);
    Route::post('/logout', [AuthController::class, 'logout']);
});
