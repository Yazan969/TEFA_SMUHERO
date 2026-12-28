<?php

use  Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\Admin\Schedules\ScheduleController;

Route::apiResource('schedules', ScheduleController::class)
->parameters([
    'schedules' => 'id',
])
->only([
    'index',
    'store',
    'show',
    'update',
]);