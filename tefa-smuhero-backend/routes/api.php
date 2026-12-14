<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// mengambil data user yang sedang login
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth.sanctum');

// memanggil route auth api v1
require __DIR__ . '/api/v1/auth/auth.php';

// memanggil seluruh route admin api v1
require __DIR__ . '/api/v1/admin/admin.php';
