<?php

namespace App\Providers;

// Mengimpor Interface Repository.
use App\Interfaces\Repositories\Academic\ClassRepositoryInterface;
use App\Interfaces\Repositories\Academic\SubjectRepositoryInterface;

// Mengimpor implementasi Repository.
use App\Repositories\Academic\ClassRepository;
use App\Repositories\Academic\SubjectRepository;

use App\Interfaces\Repositories\Academic\TeacherRepositoryInterface;

// Mengimpor implementasi Repository.
use App\Repositories\Academic\TeacherRepository;
use App\Interfaces\Repositories\Academic\AcademicYearRepositoryInterface;

// Mengimpor implementasi Repository.
use App\Repositories\Academic\ClassRepository;
use App\Repositories\Academic\AcademicYearRepository;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    // Mendaftarkan hubungan Interface dengan implementasinya.
    public function register(): void
    {
        // Binding Repository Class.
        $this->app->bind(
            ClassRepositoryInterface::class,
            ClassRepository::class
        );

        // Binding Repository Subject.
        $this->app->bind(
            SubjectRepositoryInterface::class,
            SubjectRepository::class
          
        $this->app->bind(
            TeacherRepositoryInterface::class,
            TeacherRepository::class
        );

        $this->app->bind(
            AcademicYearRepositoryInterface::class,
            AcademicYearRepository::class
        );
    }

    public function boot(): void
    {
        //
    }
}
