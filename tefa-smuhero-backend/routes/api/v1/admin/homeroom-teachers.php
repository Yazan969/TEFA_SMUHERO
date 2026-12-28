<?php

use App\Http\Controllers\Api\V1\Admin\HomeroomTeachers\HomeroomTeacherController;
use Illuminate\Support\Facades\Route;

Route::apiResource('homeroom-teachers', HomeroomTeacherController::class)
->parameters(['homeroom-teachers' => 'id'])
->only([
    'index',
    'show',
    'store',
    'update',
    'delete'
]);

Route::patch(
    'homeroom-teachers/{id}/activate',
    [HomeroomTeacherController::class,'activateTeacher']
);

Route::patch(
    'homeroom-teachers/{id}/inactivate',
    [HomeroomTeacherController::class,'inactivateTeacher']
);