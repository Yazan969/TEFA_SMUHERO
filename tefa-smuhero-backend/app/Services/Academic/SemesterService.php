<?php

namespace App\Services\Academic;

use App\Enums\Academic\StatusEnum;
use App\Interfaces\Repositories\Academic\SemesterRepositoryInterface;
use App\Models\Academic\Semester;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class SemesterService
{

    public function __construct(
        protected SemesterRepositoryInterface $semesterRepository
    ) {}

    public function getAllSemester(): Collection
    {
        return $this->semesterRepository->getAll();
    }
    public function getSemesterById(int|string $id): ?Semester
    {
        return $this->semesterRepository->find($id);
    }
    public function createSemester(array $data): Semester
    {
        $data['status'] = StatusEnum::Inactive;
        return $this->semesterRepository->create($data);
    }
    public function updateSemester(int|string $id, array $data): ?Semester
    {
        $exist = $this->semesterRepository->find($id);

        if (!$exist) {
            return null;
        }

        return $this->semesterRepository->update($id, $data);
    }
    public function deleteSemester(int|string $id): bool
    {
        $exist = $this->semesterRepository->find($id);

        if (!$exist) {
            return false;
        }

        return $this->semesterRepository->delete($id);
    }

    public function activateSemester(int|string $id): ?Semester
    {
        $semesterTarget = $this->semesterRepository->find($id);

        if (!$semesterTarget) {
            return null;
        }

        return DB::transaction(function () use ($id) {
            $this->semesterRepository->inactivateOtherSemester($id);

            return $this->semesterRepository->update($id, ['status' => StatusEnum::Active->value]);
    });
    }
}
