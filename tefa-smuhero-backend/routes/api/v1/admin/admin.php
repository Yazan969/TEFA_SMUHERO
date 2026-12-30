<?php

use Illuminate\Support\Facades\Route;

// mengelompokan seluruh route admin api v1
Route::prefix('v1/admin')
    ->middleware(['auth:sanctum', 'role:admin'])
    ->group(function () {

        // memanggil route pengelolaan siswa
        require __DIR__ . '/students.php';

        // memanggil route pengelolaan guru
        require __DIR__ . '/teachers.php';

        // route pengelolaan kelas
        require __DIR__ . '/classes.php';

        // memanggil route pengelolaan kelas
        require __DIR__ . '/subjects.php';

        // route pengelolaam tahn ajaran
        require __DIR__ . '/academic-years.php';

        // memanggil route pengelolaan tahun ajaran
        require __DIR__ . '/semesters.php';

        // memanggil route pengelolaan rombel
        require __DIR__ . '/study-groups.php';

        // memanggil route pengelolaan wali kelas
        require __DIR__ . '/homeroom-teachers.php';

        // memanggil route pengelolaan posisi
        require __DIR__ . '/positions.php';

        // memanggil route pengelolaan posisi guru
        require __DIR__ . '/teacher-positions.php';

        // memanggil route pengelolaan jurusan
        require __DIR__ . '/majors.php';

        // memanggil route pengelolaan jadwal
        require __DIR__ . '/schedules.php';

        // memanggil route untuk melihat jurnal guru
        require __DIR__ . '/teacher-journals.php';

        // Memanggil route pengelolaan pengampu mata pelajaran
        require __DIR__ . '/subject-teachers.php';
    });
