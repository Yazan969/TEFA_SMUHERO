<?php

namespace App\Services\Academic;

use App\Interfaces\Repositories\Academic\StudentRepositoryInterface;
use App\Models\User;
use App\Models\Academic\Student;
use Illuminate\Database\Eloquent\Collection;


class StudentService
{
    public function __construct(
        protected StudentRepositoryInterface $studentRepository
    ) {}

    //Mengambil seluruh data siswa.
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
        return $this->studentRepository->create($data);
    }
    public function updateStudent(int|string $id, array $data): ?Student
    {
        $student = $this->studentRepository->find($id);

        if (!$student) {
            return null;
        }

        return $this->studentRepository->update($id, $data);
    }

    public function deleteStudent(int|string $id): bool
    {
        $student = $this->studentRepository->find($id);

        if (!$student) {
            return false;
        }

        return $this->studentRepository->delete($id);
    }

    // public function deactivateStudent(int|string $id): Student
    // {
    //     return $this->studentRepository->update($id, [
    //         'status' => 'inactive'
    //     ]);
    // }
}
