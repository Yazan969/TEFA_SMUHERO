<?php

namespace App\Repositories\Academic;

use App\Interfaces\Repositories\Academic\ScheduleRepositoryInterface;
use App\Models\Academic\Schedule;
use App\Repositories\BaseRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ScheduleRepository extends BaseRepository implements ScheduleRepositoryInterface
{
    public function __construct()
    {
        parent::__construct(new Schedule());
    }

    public function paginate(int $perPage = 10): LengthAwarePaginator
    {
        return $this->model->newQuery()->paginate($perPage);
    }
}