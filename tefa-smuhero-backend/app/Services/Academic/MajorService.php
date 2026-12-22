<?php

namespace App\Services\Academic;

use App\Interfaces\Repositories\Academic\MajorRepositoryInterface;
use App\Models\Academic\Major;
use Illuminate\Database\Eloquent\Collection;

class MajorService
{
    // menerima repository melalui dependency injection
    public function __construct(
        protected MajorRepositoryInterface $majorRepository
    ){}

    // mengambil seluruh jurusan
    public function getAllMajors(): Collection
    {
        return $this->majorRepository->getAll();
    }

    // mencari jurusan berdasarkan id
    public function getMajorById(int $id): ?Major
    {
        return $this->majorRepository->find($id);
    }

    // membuat data jurusan baru
    public function createMajor(array $data): Major
    {
        return $this->majorRepository->create($data);

    }


    // memperbarui jurusan berdasarkan id
    public function updateMajor(int $id, array $data): ?Major
    {
        // memastikan jurusan tersedia sebelum di perbarui.
        if (!$this->majorRepository->find($id)) {
            return null;
        }

        return $this->majorRepository->update($id, $data);
    }
}