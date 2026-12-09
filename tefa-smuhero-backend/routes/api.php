<?php

use App\Http\Controllers\Api\V1\Auth\AuthController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;


// Mengambil data user yang sedang login
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Membuat seluruh route admin API V1
require __DIR__ . '/api/v1/admin.php';
require __DIR__ . '/api/v1/auth.php';