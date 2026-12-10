
<?php

use App\Http\Controllers\Api\V1\Admin\Teachers\TeacherController;
use Illuminate\Support\Facades\Route;

// Route CRUD pengelolaan guru.
Route::apiResource('teachers', TeacherController::class)
    ->parameters(['teachers' => 'id'])
    ->only([
        'index',
        'store',
        'show',
        'update',
        'destroy',
    ]);
