<?php
use App\Http\Controllers\Api\V1\Homeroom\HomeroomTeacherController;
use Illuminate\Support\Facades\Route;

Route::apiResource('homeroom-teacher', HomeroomTeacherController::class)
->parameters(['homeroom-teacher' => 'id'])
->only([
    'index',
    'show',
    'store',
    'update',
    'delete'
]);

Route::patch(
    'homeroom-teacher/{id}/activate',
    [HomeroomTeacherController::class,'activateTeacher']
);

Route::patch(
    'homeroom-teacher/{id}/inactivate',
    [HomeroomTeacherController::class,'inactivateTeacher']
);