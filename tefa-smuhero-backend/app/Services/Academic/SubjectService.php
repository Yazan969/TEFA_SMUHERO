<?php

namespace App\Services\Academic;

use App\Interfaces\Repositories\Academic\SubjectRepositoryInterface;
use App\Models\Academic\Subject;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class SubjectService
{
    // Menerima Repository melalui Dependency Injection.
    public function __construct(
        protected SubjectRepositoryInterface $subjectRepository
    ) {}

    // Mengambil seluruh data mapel dengan pagination.
    public function getAllSubjects(int $perPage = 10): LengthAwarePaginator
    {
        return $this->subjectRepository->paginate($perPage);
    }

    // Mencari mapel berdasarkan ID.
    public function getSubjectById(int $id): ?Subject
    {
        return $this->subjectRepository->find($id);
    }

    // Membuat data mapel baru.
    public function createSubject(array $data): Subject
    {
        return $this->subjectRepository->create($data);
    }

    // Memperbarui data mapel.
    public function updateSubject(int $id, array $data): ?Subject
    {
        // Memastikan mapel tersedia sebelum diperbarui.
        if (!$this->subjectRepository->find($id)) {
            return null;
        }

        return $this->subjectRepository->update($id, $data);
    }
}
