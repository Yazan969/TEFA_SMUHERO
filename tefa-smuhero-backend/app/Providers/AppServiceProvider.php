<?php

namespace App\Providers;

use App\Interfaces\Repositories\Academic\ClassRepositoryInterface;
use App\Interfaces\Repositories\Academic\SubjectRepositoryInterface;
use App\Interfaces\Repositories\Academic\TeacherRepositoryInterface;
use App\Interfaces\Repositories\Academic\AcademicYearRepositoryInterface;
use App\Interfaces\Repositories\Academic\MajorRepositoryInterface;

use App\Repositories\Academic\ClassRepository;
use App\Repositories\Academic\SubjectRepository;
use App\Repositories\Academic\TeacherRepository;
use App\Repositories\Academic\AcademicYearRepository;
use App\Repositories\Academic\MajorRepository;

use Illuminate\Support\ServiceProvider;
use App\Interfaces\Repositories\Academic\PositionRepositoryInterface;
use App\Repositories\Academic\PositionRepository;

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
        );

        // Binding Repository Teacher.
        $this->app->bind(
            TeacherRepositoryInterface::class,
            TeacherRepository::class
        );

        // Binding Repository Academic Year.
        $this->app->bind(
            AcademicYearRepositoryInterface::class,
            AcademicYearRepository::class
        );
        $this->app->bind(
            PositionRepositoryInterface::class,
            PositionRepository::class
        );

        // binding repository major
        $this->app->bind(
            MajorRepositoryInterface::class,
            MajorRepository::class
        );
    }

    public function boot(): void
    {
        //
    }
}
