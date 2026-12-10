
<?php

use App\Http\Controllers\Api\V1\Admin\AcademicYears\AcademicYearController;
use Illuminate\Support\Facades\Route;

// Route CRUD pengelolaan tahun ajaran.
Route::apiResource('academic-years', AcademicYearController::class)
    ->parameters(['academic-years' => 'id'])
    ->only([
        'index',
        'store',
        'show',
        'update',
        'destroy',
    ]);

// Route untuk mengaktifkan tahun ajaran.
Route::patch(
    'academic-years/{id}/activate',
    [AcademicYearController::class, 'activate']
);

