<?php

use App\Http\Controllers\Api\V1\Admin\Teachers\TeacherPositionController;
use Illuminate\Support\Facades\Route;

// Route untuk pengelolaan penugasan jabatan guru.
Route::prefix('teacher-positions')->group(function () {

    // Menetapkan jabatan kepada guru.
    Route::post('/', [TeacherPositionController::class, 'store']);

    // Mengakhiri penugasan jabatan guru.
    Route::patch('/{id}/end', [TeacherPositionController::class, 'end']);

    // Mengaktifkan kembali penugasan jabatan guru.
    Route::patch('/{id}/reactivate', [TeacherPositionController::class, 'reactivate']);

});

// Mengambil seluruh riwayat jabatan berdasarkan guru.
Route::get(
    'teachers/{teacherId}/positions',
    [TeacherPositionController::class, 'history']
);
