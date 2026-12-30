<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\Admin\Majors\MajorController;

// Route khusus pengelolaan data jurusan
Route::apiResource('majors', MajorController::class)
    ->parameters([
        'majors' => 'id',
    ])
    ->only([
        'index',
        'store',
        'show',
        'update',
    ]);