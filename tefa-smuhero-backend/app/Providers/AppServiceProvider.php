<?php

namespace App\Providers;

use App\Interfaces\Repositories\Academic\ClassRepositoryInterface;
use App\Interfaces\Repositories\Academic\SemesterRepositoryInterface;
use App\Interfaces\Repositories\Academic\StudyGroupRepositoryInterface;
use App\Interfaces\Repositories\Academic\SubjectRepositoryInterface;
use App\Interfaces\Repositories\HomeroomTeacherRepositoryInterface;
use App\Repositories\Academic\ClassRepository;
use App\Repositories\Academic\HomeroomTeacherRepository;
use App\Repositories\Academic\StudyGroupRepository;
use App\Repositories\Academic\SubjectRepository;
use App\Interfaces\Repositories\Academic\TeacherRepositoryInterface;
use App\Repositories\Academic\TeacherRepository;
use App\Interfaces\Repositories\Academic\AcademicYearRepositoryInterface;
use App\Interfaces\Repositories\Academic\StudentRepositoryInterface;
use App\Repositories\Academic\AcademicYearRepository;
use App\Repositories\Academic\SemesterRepository;
use App\Repositories\Academic\StudentRepository;
use Illuminate\Support\ServiceProvider;
use App\Interfaces\Repositories\Academic\PositionRepositoryInterface;
use App\Repositories\Academic\PositionRepository;
use App\Interfaces\Repositories\Academic\TeacherPositionRepositoryInterface;
use App\Repositories\Academic\TeacherPositionRepository;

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

        $this->app->bind(
            TeacherRepositoryInterface::class,
            TeacherRepository::class
        );

        $this->app->bind(
            StudentRepositoryInterface::class,
            StudentRepository::class
        );

        $this->app->bind(
            AcademicYearRepositoryInterface::class,
            AcademicYearRepository::class
        );

        $this->app->bind(
            SemesterRepositoryInterface::class,
            SemesterRepository::class
        );

        $this->app->bind(
            StudyGroupRepositoryInterface::class,
            StudyGroupRepository::class,
        );

        $this->app->bind(
            PositionRepositoryInterface::class,
            PositionRepository::class
        );

        $this->app->bind(
            TeacherPositionRepositoryInterface::class,
            TeacherPositionRepository::class
        );

        $this->app->bind(
            HomeroomTeacherRepositoryInterface::class,
            HomeroomTeacherRepository::class
        );
    }

    public function boot(): void
    {
        //
    }
}
