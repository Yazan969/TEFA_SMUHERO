<?php

namespace App\Interfaces\Repositories\Academic;

use App\Enums\Academic\StatusEnum;
use App\Interfaces\Base\BaseInterface;

//pengelolaan siswa menggunakan base
interface SemesterRepositoryInterface extends BaseInterface
{
    public function inactivateOtherSemester(int|string $id);
}
