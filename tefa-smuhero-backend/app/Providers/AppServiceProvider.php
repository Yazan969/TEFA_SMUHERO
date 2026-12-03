<?php

namespace App\Providers;

// Mengimpor Interface Repository.
use App\Interfaces\Repositories\Academic\ClassRepositoryInterface;

// Mengimpor implementasi Repository.
use App\Repositories\Academic\ClassRepository;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    // Mendaftarkan hubungan Interface dengan implementasinya.
    public function register(): void
    {
        $this->app->bind(
            ClassRepositoryInterface::class,
            ClassRepository::class
        );
    }

    public function boot(): void
    {
        //
    }
}
