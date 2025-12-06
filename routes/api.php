<?php

use Illuminate\Http\Request;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\InventarisController;
use Illuminate\Support\Facades\Route;

Route::get('/user', [AuthController::class, 'dump']);

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/items', [InventarisController::class, 'index']);
Route::post('/items', [InventarisController::class, 'store']);

Route::middleware('auth:sanctum')->group(function () {
    
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/items/{id}', [InventarisController::class, 'show']);
    Route::put('/items/{id}', [InventarisController::class, 'update']);
    Route::delete('/items/{id}', [InventarisController::class, 'destroy']);
});
