<?php

namespace App\Providers;

use App\Interfaces\Repositories\Academic\AcademicYearRepositoryInterface;
use App\Interfaces\Repositories\Academic\ClassRepositoryInterface;
use App\Interfaces\Repositories\Academic\HomeroomTeacherRepositoryInterface;
use App\Interfaces\Repositories\Academic\MajorRepositoryInterface;
use App\Interfaces\Repositories\Academic\PositionRepositoryInterface;
use App\Interfaces\Repositories\Academic\SemesterRepositoryInterface;
use App\Interfaces\Repositories\Academic\StudentRepositoryInterface;
use App\Interfaces\Repositories\Academic\StudyGroupRepositoryInterface;
use App\Interfaces\Repositories\Academic\SubjectRepositoryInterface;
use App\Interfaces\Repositories\Academic\TeacherPositionRepositoryInterface;
use App\Interfaces\Repositories\Academic\TeacherRepositoryInterface;
use App\Interfaces\Repositories\Academic\ScheduleRepositoryInterface;
use App\Interfaces\Repositories\Counseling\CounselingNoteRepositoryInterface;
use App\Interfaces\Repositories\Counseling\ViolationRepositoryInterface;
use App\Interfaces\Repositories\Academic\TeacherJournalRepositoryInterface;
use App\Interfaces\Repositories\Academic\SubjectTeacherRepositoryInterface;

use App\Repositories\Academic\AcademicYearRepository;
use App\Repositories\Academic\ClassRepository;
use App\Repositories\Academic\HomeroomTeacherRepository;
use App\Repositories\Academic\MajorRepository;
use App\Repositories\Academic\PositionRepository;
use App\Repositories\Academic\SemesterRepository;
use App\Repositories\Academic\StudentRepository;
use App\Repositories\Academic\StudyGroupRepository;
use App\Repositories\Academic\SubjectRepository;
use App\Repositories\Academic\TeacherPositionRepository;
use App\Repositories\Academic\TeacherRepository;
use App\Repositories\Academic\ScheduleRepository;
use App\Repositories\Counseling\CounselingNoteRepository;
use App\Repositories\Counseling\ViolationRepository;
use App\Repositories\Academic\TeacherJournalRepository;
use App\Repositories\Academic\SubjectTeacherRepository;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    // mendaftarkan hubungan interface dengan implementasinya
   public function register(): void
{
    // Binding repository class.
    $this->app->bind(
        ClassRepositoryInterface::class,
        ClassRepository::class
    );

    // Binding repository subject.
    $this->app->bind(
        SubjectRepositoryInterface::class,
        SubjectRepository::class
    );

    // Binding repository teacher.
    $this->app->bind(
        TeacherRepositoryInterface::class,
        TeacherRepository::class
    );

    // Binding repository teacher position.
    $this->app->bind(
        TeacherPositionRepositoryInterface::class,
        TeacherPositionRepository::class
    );

    // Binding repository student.
    $this->app->bind(
        StudentRepositoryInterface::class,
        StudentRepository::class
    );

    // Binding repository academic year.
    $this->app->bind(
        AcademicYearRepositoryInterface::class,
        AcademicYearRepository::class
    );

    // Binding repository semester.
    $this->app->bind(
        SemesterRepositoryInterface::class,
        SemesterRepository::class
    );

    // Binding repository position.
    $this->app->bind(
        PositionRepositoryInterface::class,
        PositionRepository::class
    );

    // Binding repository major.
    $this->app->bind(
        MajorRepositoryInterface::class,
        MajorRepository::class
    );

    // binding repository schedule
    $this->app->bind(
        ScheduleRepositoryInterface::class,
        ScheduleRepository::class
    );
    
    $this->app->bind(
        StudyGroupRepositoryInterface::class,
        StudyGroupRepository::class
    );

    $this->app->bind(
        HomeroomTeacherRepositoryInterface::class,
        HomeroomTeacherRepository::class
    );

    $this->app->bind(
        CounselingNoteRepositoryInterface::class,
        CounselingNoteRepository::class
    );

    $this->app->bind(
        ViolationRepositoryInterface::class,
        ViolationRepository::class
    );
    

    $this->app->bind(
        TeacherJournalRepositoryInterface::class,
        TeacherJournalRepository::class
    );
     
     // Binding repository subject teacher.
     $this->app->bind(
        SubjectTeacherRepositoryInterface::class,
        SubjectTeacherRepository::class
    );
}

    public function boot(): void
    {
        //
    }
}
