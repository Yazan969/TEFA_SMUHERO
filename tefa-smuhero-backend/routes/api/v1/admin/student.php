<?php

use App\Http\Controllers\Api\V1\Admin\Subjects\SubjectController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\Admin\Classes\ClassController;
use App\Models\Academic\Student;

//Route khusus untuk mapel/subjects
Route::apiResource('student', Student::class)
->parameters([
    'student' => 'id',
])
->only([
    'index',
    'store',
    'show',
    'update',
    'destroy',
]);