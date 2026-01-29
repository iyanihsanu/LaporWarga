<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\LaporanApiController;

Route::post('/auth/register', [AuthApiController::class, 'register']);
Route::post('/auth/login', [AuthApiController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/auth/logout', [AuthApiController::class, 'logout']);

    Route::get('/laporans', [LaporanApiController::class, 'index']);
    Route::post('/laporans', [LaporanApiController::class, 'store']);
    Route::put('/laporans/{laporan}', [LaporanApiController::class, 'update']);
    Route::delete('/laporans/{laporan}', [LaporanApiController::class, 'destroy']);
});
