<?php

namespace App\Providers;

// Mengimpor Interface Repository.
use App\Interfaces\Repositories\Academic\ClassRepositoryInterface;
use App\Interfaces\Repositories\Academic\SubjectRepositoryInterface;

// Mengimpor implementasi Repository.
use App\Repositories\Academic\ClassRepository;
use App\Repositories\Academic\SubjectRepository;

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
        );
    }

    public function boot(): void
    {
        //
    }
}
