<?php
namespace App\Services\Academic;

use App\Interfaces\Repositories\Academic\StudentRepositoryInterface;
use App\Models\User;
use App\Models\Academic\Student;
use Illuminate\Database\Eloquent\Collection;


class StudentService{
    public function __construct(
    protected StudentRepositoryInterface $studentRepository
    )
    {}

    public function createStudent(array $studentData): Student
    {
        return $this->studentRepository->create($studentData);
    }

    //Mengambil seluruh data siswa.
    public function getAllStudent(): Collection
    {
        return $this->studentRepository->getAll();
    }

    // Mencari data siswa berdasarkan NIS.
    public function updateStudent(int|string $id, array $data): Student
    {
        return $this->studentRepository->update($id, $data);
    }

    // Menonaktifkan siswa tanpa menghapus data permanen.
    public function deactivateStudent(int|string $id): Student
    {
        return $this->studentRepository->update($id, [
            'status' => 'inactive'
        ]);
    }
}
?>