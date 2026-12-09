<?php

use App\Http\Controllers\Api\V1\Admin\Subjects\SubjectController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\Admin\Classes\ClassController;

//Route khusus untuk mapel/subjects
Route::apiResource('subjects', SubjectController::class)
->parameters([
    'subjects' => 'id',
])
->only([
    'index',
    'store',
    'show',
    'update',
]);