<?php

namespace App\Repositories\Academic;

use App\Interfaces\Repositories\Academic\SemesterRepositoryInterface;
use App\Models\Academic\Semester;
use App\Repositories\BaseRepository;

// Repository khusus untuk mengelola data kelas.
class SemesterRepository extends BaseRepository implements SemesterRepositoryInterface
{
    // Menghubungkan BaseRepository dengan model SchoolClass.
    public function __construct()
    {
        parent::__construct(new Semester());
    }
}