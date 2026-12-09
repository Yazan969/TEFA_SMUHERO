
<?php

use App\Http\Controllers\Api\V1\Admin\AcademicYears\AcademicYearController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\Admin\Classes\ClassController;
use App\Http\Controllers\Api\V1\Admin\Teachers\TeacherController;

// Mengelompokkan seluruh endpoint API V1 khusus Admin.
Route::prefix('v1/admin')->middleware(['auth:sanctum', 'role:admin'])->group(function () {

    // Mendaftarkan seluruh route untuk pengelolaan kelas.
    Route::apiResource('classes', ClassController::class)

        // Mengubah parameter URL default {class} menjadi {id}.
        ->parameters([
            'classes' => 'id',
        ])

        // Menentukan operasi CRUD yang tersedia.
        ->only([
            'index',
            'store',
            'show',
            'update',
            'destroy',
        ]);

    Route::apiResource('teachers', TeacherController::class)

        // Mengubah parameter URL default {teachers} menjadi {id}.
        ->parameters([
            'teachers' => 'id',
        ])

        // Menentukan operasi CRUD yang tersedia.
        ->only([
            'index',
            'store',
            'show',
            'update',
            'destroy',
        ]);

    // Routing untuk CRUD tahun ajaran.
    Route::apiResource('academic-years', AcademicYearController::class)
        ->parameters(['academic-years' => 'id'])
        ->only(['index', 'store', 'show', 'update', 'destroy']);

    // Routing untuk mengaktifkan tahun ajaran.
    Route::patch('academic-years/{id}/activate', [AcademicYearController::class, 'activate']);
});
