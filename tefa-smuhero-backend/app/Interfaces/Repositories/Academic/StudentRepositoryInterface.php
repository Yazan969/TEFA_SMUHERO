<?php
namespace App\Interfaces\Repositories\Academic;

use App\Interfaces\Base\BaseInterface;
use App\Models\Academic\Student;

//pengelolaan siswa menggunakan base
interface StudentRepositoryInterface extends BaseInterface
{
    //mencari data berdasarkan NIS
    public function findStudentByStudentNumber(string $studentNumber): ?Student;
}
?>