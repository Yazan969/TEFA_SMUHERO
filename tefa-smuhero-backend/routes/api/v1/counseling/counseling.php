<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\Counseling\CounselingNoteController;

Route::middleware('auth:sanctum')
    ->prefix('v1/counseling-notes')
    ->group(function () {

        // Menampilkan seluruh catatan konseling.
        Route::get('/', [CounselingNoteController::class, 'index']);

        // Membuat catatan konseling.
        Route::post('/', [CounselingNoteController::class, 'store']);

        // Menampilkan detail catatan konseling.
        Route::get('/{id}', [CounselingNoteController::class, 'show']);

        // Memperbarui catatan konseling.
        Route::put('/{id}', [CounselingNoteController::class, 'update']);

        // Menonaktifkan catatan konseling.
        Route::patch('/{id}/deactivate', [
            CounselingNoteController::class,
            'deactivate',
        ]);
    });