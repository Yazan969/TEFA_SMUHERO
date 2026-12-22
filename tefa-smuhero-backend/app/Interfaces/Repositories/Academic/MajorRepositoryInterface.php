<?php

namespace App\Interfaces\Repositories\Academic;

use App\Interfaces\Base\GetAllInterface;
use App\Interfaces\Base\FindInterface;
use App\Interfaces\Base\CreateInterface;
use App\Interfaces\Base\UpdateInterface;


// kontrak khusus untuk repository jurusan
interface MajorRepositoryInterface extends
GetAllInterface,
FindInterface,
CreateInterface,
UpdateInterface

{
    //
}