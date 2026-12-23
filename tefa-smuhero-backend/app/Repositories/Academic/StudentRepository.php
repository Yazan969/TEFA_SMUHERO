<?php

namespace App\Repositories\Academic;

use App\Interfaces\Repositories\Academic\StudentRepositoryInterface;
use App\Models\Academic\Student;
use App\Repositories\BaseRepository;

class StudentRepository extends BaseRepository implements StudentRepositoryInterface
{
    public function __construct()
    {
        parent::__construct(new Student());
    }
}
