<?php

use App\Http\Controllers\Api\V1\Admin\Positions\PositionController;
use Illuminate\Support\Facades\Route;

// Route CRUD pengelolaan jabatan guru.
Route::apiResource('positions', PositionController::class)
    ->parameters(['positions' => 'id'])
    ->only([
        'index',
        'store',
        'show',
        'update',
        'destroy',
    ]);
