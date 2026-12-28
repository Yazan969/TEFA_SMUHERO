<?php

use App\Http\Controllers\Api\V1\Admin\Students\StudentController;
use Illuminate\Support\Facades\Route;

//Route khusus untuk pengelolaan data Siswa
Route::apiResource('students', StudentController::class)
    ->parameters([
        'students' => 'id',
    ])
    ->only([
        'index',
        'store',
        'show',
        'update',
        'destroy',
    ]);

Route::patch(
    'students/{id}/activate',
    [StudentController::class,'activateStudent']
);

Route::patch(
    'students/{id}/inactivate',
    [StudentController::class,'inactivateStudent']
);