<?php

use Illuminate\Support\Facades\Route;

// Mengelompokkan seluruh route Admin API V1.
Route::prefix('v1/admin')
    ->middleware(['auth:sanctum', 'role:admin'])
    ->group(function () {
        require __DIR__ . '/students.php';
        require __DIR__ . '/teachers.php';
        require __DIR__ . '/classes.php';
        require __DIR__ . '/subjects.php';
        require __DIR__ . '/academic-years.php';
        require __DIR__ . '/semesters.php';
        require __DIR__ . '/study-groups.php';
        require __DIR__ . '/homeroom-teachers.php';
        require __DIR__ . '/positions.php';
        require __DIR__ . '/teacher-positions.php';
    });
