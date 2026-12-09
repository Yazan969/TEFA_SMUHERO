<?php

namespace App\Repositories\Academic;

use App\Interfaces\Repositories\Academic\TeacherRepositoryInterface;
use App\Models\Academic\Teacher;
use App\Repositories\BaseRepository;
use Override;

class TeacherRepository extends BaseRepository implements TeacherRepositoryInterface
{

    // Menghubungkan repository dengan model Teacher.
    public function __construct()
    {
        return parent::__construct(new Teacher());
    }

    // Mencari guru berdasarkan nomor induk pegawai.
    public function findByEmployeeNumber(string $employeeNumber): ?Teacher
    {
        return $this->model
            ->newQuery()
            ->where('employee_number', $employeeNumber)
            ->first();
    }
}
