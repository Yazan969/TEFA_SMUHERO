<?php

use App\Http\Controllers\Api\V1\Auth\AuthController;
use Illuminate\Support\Facades\Route;

// Auth
Route::post('/register', [AuthController::class, 'register']);

Route::middleware(['auth:sanctum', 'abilities:complete-profile'])
    ->post('/register/profile', [AuthController::class, 'registerProfile']);

Route::post('/login', [AuthController::class, 'login']);

Route::middleware(['auth:sanctum', 'abilities:*'])
    ->post('/logout', [AuthController::class, 'logout']);

Route::middleware(['auth:sanctum', 'abilities:*'])
    ->patch('/profile', [AuthController::class, 'updateProfile']);