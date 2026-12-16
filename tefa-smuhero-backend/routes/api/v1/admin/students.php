<?php

use App\Http\Controllers\Api\V1\Admin\Students\StudentController;
use Illuminate\Support\Facades\Route;
use App\Models\Academic\Student;

//Route khusus untuk mapel/subjects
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
