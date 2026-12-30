
<?php

use App\Http\Controllers\Api\V1\Admin\Teachers\TeacherController;
use Illuminate\Support\Facades\Route;

// mengambil data registrasi guru yang menunggu acc
Route::get('/teachers/pending-registrations', [TeacherController::class, 'pendingRegistrations']);

// menyetujui registrasi guru
Route::patch('/teachers/{id}/approve', [TeacherController::class, 'approveRegistration']);

//menolak registrasi guru
Route::patch('/teachers/{id}/reject', [TeacherController::class, 'rejectRegistration']);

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
