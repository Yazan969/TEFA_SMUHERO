
<?php

use Illuminate\Support\Facades\Route;

// Mengelompokkan seluruh route Admin API V1.
Route::prefix('v1/admin')
    ->middleware(['auth:sanctum', 'role:admin'])
    ->group(function () {

        // Memanggil route khusus pengelolaan guru.
        require __DIR__ . '/teachers.php';

        // Memanggil route khusus pengelolaan kelas.
        require __DIR__ . '/classes.php';

        // Memanggil route khusus pengelolaan mata pelajaran.
        require __DIR__ . '/subjects.php';

        // Memanggil route khusus pengelolaan tahun ajaran.
        require __DIR__ . '/academic-years.php';
        require __DIR__ . '/positions.php';
    });
