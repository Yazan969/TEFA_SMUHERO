<?php

use App\Http\Controllers\Api\V1\Admin\TeacherJournals\TeacherJournalController;
use Illuminate\Support\Facades\Route;

Route::apiResource('teacher-journals', TeacherJournalController::class)
->parameters(['teacher-journals' => 'id'])
->only(['index', 'show']);