<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\LieuController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->group(function () {

    Route::get('/lieux', [LieuController::class,'index']);

    Route::post('/lieux', [LieuController::class,'store']);

    Route::get('/profile', [AuthController::class, 'profile']);

    Route::post('/logout', [AuthController::class, 'logout']);
    
    Route::put('/lieux/{id}/favorite',[LieuController::class, 'toggleFavorite']);

});

    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/test', [LieuController::class, 'test']);

    Route::get('/auth/google/redirect', [AuthController::class,'googleRedirect']);
    Route::get('/auth/google/callback', [AuthController::class,'googleCallback']);
    
