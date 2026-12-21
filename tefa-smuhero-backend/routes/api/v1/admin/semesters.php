<?php

use App\Http\Controllers\Api\V1\Admin\Semesters\SemesterController;
use Illuminate\Support\Facades\Route;

//Route khusus pengelolaan data Semester
Route::apiResource('semesters', SemesterController::class)
    ->parameters(['semesters' => 'id'])
    ->only(
        'index',
        'show',
        'store',
        'update',
        'destroy'
    );

Route::patch(
    'semesters/{id}/activate',
    [SemesterController::class,'activate']
);
