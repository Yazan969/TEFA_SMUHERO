<?php

use App\Http\Controllers\Api\V1\Teacher\TeacherJournals\TeacherJournalController;
use Illuminate\Support\Facades\Route;

Route::apiResource('teacher-journals', TeacherJournalController::class)
->parameters(['teacher-journals' => 'id'])
->only([
    'index',
    'store',
    'update',
    'destroy'
]);