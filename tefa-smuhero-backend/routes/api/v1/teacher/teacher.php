<?php

use Illuminate\Support\Facades\Route;

// mengelompokan seluruh route teacher api v1
Route::prefix('v1/teacher')
    ->middleware(['auth:sanctum', 'role:teacher'])
    ->group(function () {

        // memanggil route pengelolaan jurnal guru
        require __DIR__ . '/teacher-journals.php';

    });