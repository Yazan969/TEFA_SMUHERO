<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\Admin\StudyGroup\StudyGroupController;

Route::apiResource('study-group', StudyGroupController::class)
->parameters(['study-group' => 'id'])
->only(
    'index',
    'show',
    'store',
    'update',
    'destroy'
);

Route::patch(
    'studyGroup/{id}/activate',
    [studyGroupController::class,'activate']
);
Route::patch(
    'studyGroup/{id}/deactivate',
    [studyGroupController::class,'diactivate']
);