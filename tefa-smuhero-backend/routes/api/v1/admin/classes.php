<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\Admin\Classes\ClassController;

//Route khusus pengelolaan data kelas 
Route::apiResource('classes', ClassController::class)
->parameters([
    'classes' => 'id',
])
->only([
    'index',
    'store',
    'show',
    'update',
]);