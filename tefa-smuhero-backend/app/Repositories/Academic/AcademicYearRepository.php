<?php

namespace App\Repositories\Academic;

use App\Interfaces\Repositories\Academic\AcademicYearRepositoryInterface;
use App\Models\Academic\AcademicYear;
use App\Repositories\BaseRepository;

// Repository khusus untuk mengelola data tahun ajaran.
class AcademicYearRepository extends BaseRepository implements AcademicYearRepositoryInterface
{
    // Menghubungkan BaseRepository dengan model AcademicYear.
    public function __construct()
    {
        parent::__construct(new AcademicYear());
    }
}