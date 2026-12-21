<?php

namespace App\Services\Academic;

use App\Enums\Academic\StatusEnum;
use App\Interfaces\Repositories\Academic\StudyGroupRepositoryInterface;
use App\Models\StudyGroup;
use Illuminate\Support\Collection;

class StudyGroupService
{
    public function __construct(
        protected StudyGroupRepositoryInterface $studyGroupRepository
    ) {}

    public function getAllStudyGroup(): Collection
    {
        return $this->studyGroupRepository->getAll();
    }
    public function getStudyGroupById(int|string $id): ?StudyGroup
    {
        return $this->studyGroupRepository->find($id);
    }
    public function createStudyGroup(array $data): StudyGroup
    {
        $data['status'] = StatusEnum::Active;
        return $this->studyGroupRepository->create($data);
    }
    public function updateStudyGroup(int|string $id, array $data): ?StudyGroup
    {
        $exist = $this->studyGroupRepository->find($id);

        if (!$exist) {
            return null;
        }

        return $this->studyGroupRepository->update($id, $data);
    }
    public function deleteStudyGroup(int|string $id): bool
    {
        $exist = $this->studyGroupRepository->find($id);

        if (!$exist) {
            return false;
        }

        return $this->studyGroupRepository->delete($id);
    }
    public function activateStudyGroup(int|string $id): ?StudyGroup
    {
        $data = $this->studyGroupRepository->find($id);

        if (!$data) {
            return null;
        }

        return $this->studyGroupRepository->update($id, ['status' => StatusEnum::Active]);
    }
    public function inactivateStudyGroup(int|string $id): ?StudyGroup
    {
        $data = $this->studyGroupRepository->find($id);

        if (!$data) {
            return null;
        }

        return $this->studyGroupRepository->update($id, ['status' => StatusEnum::Inactive]);
    }
}
