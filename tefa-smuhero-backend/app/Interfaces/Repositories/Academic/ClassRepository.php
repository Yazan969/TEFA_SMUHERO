<?php

namespace App\Repositories\Academic;

use App\Interfaces\Repositories\Academic\ClassRepositoryInterface;
use App\Models\Academic\SchoolClass;
use App\Repositories\BaseRepository;

// Repository khusus untuk mengelola data kelas.
class ClassRepository extends BaseRepository implements ClassRepositoryInterface
{
    // Menghubungkan BaseRepository dengan model SchoolClass.
    public function __construct()
    {
        parent::__construct(new SchoolClass());
    }
}
