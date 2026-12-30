<?php

use App\Http\Controllers\Api\V1\Admin\SubjectTeachers\SubjectTeacherController;
use Illuminate\Support\Facades\Route;

// Mengambil seluruh data pengampu mata pelajaran.
Route::get('subject-teachers', [SubjectTeacherController::class, 'index']);

// Mengambil detail pengampu berdasarkan ID.
Route::get('subject-teachers/{id}', [SubjectTeacherController::class, 'show']);

// Menambahkan pengampu mata pelajaran.
Route::post('subject-teachers', [SubjectTeacherController::class, 'store']);

// Mengganti pengampu aktif pada rombel dan mata pelajaran.
Route::post(
    'subject-teachers/{studyGroupId}/{subjectId}/replace',
    [SubjectTeacherController::class, 'replace']
);
