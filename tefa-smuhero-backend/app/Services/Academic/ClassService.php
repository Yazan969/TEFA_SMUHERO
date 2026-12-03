<?php

namespace App\Services\Academic;

use App\Interfaces\Repositories\Academic\ClassRepositoryInterface;
use App\Models\Academic\SchoolClass;
use Illuminate\Database\Eloquent\Collection;

class ClassService
{
    // Menerima Repository melalui Dependency Injection.
    public function __construct(
        protected ClassRepositoryInterface $classRepository
    ) {}

    // Mengambil seluruh data kelas.
    public function getAllClasses(): Collection
    {
        return $this->classRepository->getAll();
    }

    // Mencari kelas berdasarkan ID.
    public function getClassById(int $id): ?SchoolClass
    {
        return $this->classRepository->find($id);
    }

    // Membuat data kelas baru.
    public function createClass(array $data): SchoolClass
    {
        return $this->classRepository->create($data);
    }

    // Memperbarui kelas berdasarkan ID.
    public function updateClass(int $id, array $data): ?SchoolClass
    {
        // Memastikan kelas tersedia sebelum diperbarui.
        if (!$this->classRepository->find($id)) {
            return null;
        }

        return $this->classRepository->update($id, $data);
    }

    // Menghapus kelas berdasarkan ID.
    public function deleteClass(int $id): bool
    {
        // Memastikan kelas tersedia sebelum dihapus.
        if (!$this->classRepository->find($id)) {
            return false;
        }

        return $this->classRepository->delete($id);
    }
}