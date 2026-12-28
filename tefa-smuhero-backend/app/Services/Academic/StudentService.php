<?php

namespace App\Services\Academic;

use App\Enums\Academic\StatusEnum;
use App\Interfaces\Repositories\Academic\StudentRepositoryInterface;
use App\Models\Academic\Student;
use Illuminate\Database\Eloquent\Collection;

class StudentService
{
    public function __construct(
        protected StudentRepositoryInterface $studentRepository
    ) {}

    public function getAllStudents(): Collection
    {
        return $this->studentRepository->getAll();
    }

    public function getStudentById(int|string $id): ?Student
    {
        return $this->studentRepository->find($id);
    }
    public function createStudent(array $data): Student
    {
        $data['status'] = StatusEnum::Active;

        return $this->studentRepository->create($data);
    }
    public function updateStudent(int|string $id, array $data): ?Student
    {
        $exist = $this->studentRepository->find($id);

        if (!$exist) {
            return null;
        }

        return $this->studentRepository->update($id, $data);
    }

    public function deleteStudent(int|string $id): bool
    {
        $exist = $this->studentRepository->find($id);

        if (!$exist) {
            return false;
        }

        return $this->studentRepository->delete($id);
    }

    public function activateStudent(int|string $id): ?Student
    {
        $data = $this->studentRepository->find($id);

        if (!$data) {
            return null;
        }

        return $this->studentRepository->update($id, ['status' => StatusEnum::Active]);
    }
    public function inactivateStudyGroup(int|string $id): ?Student
    {
        $data = $this->studentRepository->find($id);

        if (!$data) {
            return null;
        }

        return $this->studentRepository->update($id, ['status' => StatusEnum::Inactive]);
    }
}
