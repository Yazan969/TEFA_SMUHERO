
<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\Admin\Classes\ClassController;

// Route untuk mengambil data user yang sedang login.
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Route untuk fitur kelas.

// Menampilkan seluruh kelas.
Route::get('/classes', [ClassController::class, 'index']);

// Menampilkan detail kelas.
Route::get('/classes/{id}', [ClassController::class, 'show']);

// Menambahkan kelas baru.
Route::post('/classes', [ClassController::class, 'store']);

// Memperbarui data kelas.
Route::put('/classes/{id}', [ClassController::class, 'update']);

// Menghapus kelas.
Route::delete('/classes/{id}', [ClassController::class, 'destroy']);
