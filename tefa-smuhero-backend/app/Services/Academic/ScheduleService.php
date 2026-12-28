<?php

namespace App\Services\Academic;

use App\Interfaces\Repositories\Academic\ScheduleRepositoryInterface;
use App\Models\Academic\Schedule;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;


class ScheduleService
{
    public function __construct(
        protected ScheduleRepositoryInterface $scheduleRepository
    ) {}

    public function getAllSchedule(int $perPage = 10): LengthAwarePaginator
    {
        return $this->scheduleRepository->paginate($perPage);
    }

    public function getScheduleById(int $id): ?Schedule
    {
        return $this->scheduleRepository->find($id);
    }

    public function createSchedule(array $data): Schedule
    {
        return $this->scheduleRepository->create($data);
    }

    public function updateSchedule(int $id, array $data): ?Schedule
    {
        if (!$this->scheduleRepository->find($id)) {
            return null;
        }

        return $this->scheduleRepository->update($id, $data);
    }
}
