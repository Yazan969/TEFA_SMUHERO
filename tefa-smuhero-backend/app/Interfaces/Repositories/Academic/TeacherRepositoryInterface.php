<?php

namespace App\Interfaces\Repositories\Academic;

use App\Interfaces\Base\BaseInterface;
use App\Models\Academic\Teacher;
use Illuminate\Database\Eloquent\Collection;

interface TeacherRepositoryInterface extends BaseInterface
{
    // Mencari data guru berdasarkan nomor induk pegawai.
    public function findByEmployeeNumber(string $employeeNumber): ?Teacher;

    // mengambil data registrasi guru untuk di accept
    public function getPendingRegistrations(): Collection;
}
