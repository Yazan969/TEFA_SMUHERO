<?php

namespace App\Interfaces\Repositories\Academic;

use App\Interfaces\Base\GetAllInterface;
use App\Interfaces\Base\FindInterface;
use App\Interfaces\Base\CreateInterface;
use App\Interfaces\Base\UpdateInterface;


//kontark khusu untuk repository kelas
//hanya mewarisi operasi yang di butuhkan oleh fitur kelas
interface ClassRepositoryInterface extends
    GetAllInterface,
    FindInterface,
    CreateInterface,
    UpdateInterface
{
    //
}
