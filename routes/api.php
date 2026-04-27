<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ContainerController;

// ── Auth (public) ─────────────────────────────────────────────────────────────
Route::post('/login', [AuthController::class, 'login']);

// ── Protégé par Sanctum ───────────────────────────────────────────────────────
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout',           [AuthController::class,      'logout']);
    Route::get('/me',                [AuthController::class,      'me']);
    Route::get('/container/{no}',    [ContainerController::class, 'show']);
    Route::get('/containers/search', [ContainerController::class, 'search']);
});
