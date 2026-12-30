<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// mengambil data useer yang login.
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth.sanctum');

// memanggil route  auth API v1
require __DIR__ . '/api/v1/auth/auth.php';

// Memanggil seluruh route admin APi v1.
require __DIR__ . '/api/v1/admin/admin.php';

// memanggil route counseling Api v1\
require __DIR__ . '/api/v1/counseling/counseling.php';

// Memanggil seluruh route teacher APi v1.
require __DIR__ . '/api/v1/teacher/teacher.php';
