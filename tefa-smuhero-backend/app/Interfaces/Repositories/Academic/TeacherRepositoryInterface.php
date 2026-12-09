<?php

namespace App\Interfaces\Repositories\Academic;

use App\Interfaces\Base\BaseInterface;
use App\Models\Academic\Teacher;

interface TeacherRepositoryInterface extends BaseInterface
{
    // Mencari data guru berdasarkan nomor induk pegawai.
    public function findByEmployeeNumber(string $employeeNumber): ?Teacher;
}
