
<?php

use App\Http\Controllers\Api\V1\Admin\Teachers\TeacherController;
use Illuminate\Support\Facades\Route;

// mengubah status guru
Route::patch('/teachers/{id}/status', [TeacherController::class, 'updateStatus']);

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
