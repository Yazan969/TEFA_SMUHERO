
<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Mengambil data user yang sedang login.
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Memanggil route Auth API V1.
require __DIR__ . '/api/v1/auth/auth.php';

// Memanggil seluruh route Admin API V1.
require __DIR__ . '/api/v1/admin/admin.php';
