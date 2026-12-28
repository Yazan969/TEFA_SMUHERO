<?php
namespace App\Services\Academic;

use App\Enums\Academic\StatusEnum;
use App\Interfaces\Repositories\Academic\HomeroomTeacherRepositoryInterface;
use App\Models\Academic\HomeroomTeacher;
use Illuminate\Database\Eloquent\Collection;

class HomeroomTeacherService{

    public function __construct(
        protected HomeroomTeacherRepositoryInterface $homeroomTeacherRepository
    ){}

    public function getAllHomeroomTeacher(): Collection
    {
        return $this->homeroomTeacherRepository->getAll();
    }
    public function getHomeroomTeacherById(int|string $id): ?HomeroomTeacher
    {
        return $this->homeroomTeacherRepository->find($id);
    }
    public function createHomeroomTeacher(array $data): HomeroomTeacher
    {
        $data['status'] = StatusEnum::Active;
        return $this->homeroomTeacherRepository->create($data);
    }
    public function updateHomeroomTeacher(int|string $id, array $data): ?HomeroomTeacher
    {
        $exist = $this->homeroomTeacherRepository->find($id);

        if(!$exist){
            return null;
        }

        return $this->homeroomTeacherRepository->update($id, $data);
    }
    public function deleteHomeroomTeacher(int|string $id): bool
    {
        $exist = $this->homeroomTeacherRepository->find($id);

        if(!$exist){
            return false;
        }

        return $this->homeroomTeacherRepository->delete($id);
    }
    public function activateHomeroomTeacher(int|string $id): ?HomeroomTeacher
    {
        $exist = $this->homeroomTeacherRepository->find($id);

        if(!$exist){
            return null;
        }

        return $this->homeroomTeacherRepository->update($id, ['status' => StatusEnum::Active]);
    }
    public function inactivateHomeroomTeacher(int|string $id): ?HomeroomTeacher
    {
        $exist = $this->homeroomTeacherRepository->find($id);

        if(!$exist){
            return null;
        }

        return $this->homeroomTeacherRepository->update($id, ['status' => StatusEnum::Inactive]);
    }
}