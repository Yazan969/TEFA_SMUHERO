<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;


// Mengambil data user yang sedang login
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

//membuat seluru route admin API V1
require __DIR__ . '/api/v1/admin/admin.php';
require __DIR__ . '/api/v1/auth/auth.php';
