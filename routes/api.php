<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MeController;
use App\Http\Controllers\Nova2LiteController;
use App\Http\Controllers\TokenController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// 認証系
Route::prefix('auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
    Route::middleware('auth:sanctum')->post('/logout', [AuthController::class, 'logout']);
    Route::prefix('token')->group(function () {
        Route::post('/refresh', [TokenController::class, 'refresh']);
    });
});

// 認証済みユーザーのみアクセス可能なルート
Route::middleware(['auth:sanctum'])->group(function () {
    // Nova2Lite関連
    Route::prefix('nova2lite')->group(function () {
        Route::post('/talk', [Nova2LiteController::class, 'talk']);
        Route::get('/history', [Nova2LiteController::class, 'getHistory']);
    });

    // ユーザー操作関連
    Route::apiResource('users', UserController::class);

    // 自分自身の情報を取得・更新するルート
    Route::get('/me', [MeController::class, 'show']);
    Route::put('/me', [MeController::class, 'update']);
});
