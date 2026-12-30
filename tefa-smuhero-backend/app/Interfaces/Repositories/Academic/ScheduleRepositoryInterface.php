<?php

namespace App\Interfaces\Repositories\Academic;


use App\Interfaces\Base\FindInterface;
use App\Interfaces\Base\CreateInterface;
use App\Interfaces\Base\UpdateInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;


interface ScheduleRepositoryInterface extends
    FindInterface,
    CreateInterface,
    UpdateInterface
    {
        // mengambil jadwal menggunakan pagination.
        public function paginate(int $perPage = 10):
        LengthAwarePaginator;
    }
