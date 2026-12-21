<?php

namespace App\Services\Academic;

use App\Interfaces\Repositories\Academic\PositionRepositoryInterface;
use App\Models\Academic\Position;
use Illuminate\Database\Eloquent\Collection;

class PositionService
{
    // Menghubungkan Service dengan PositionRepository.
    public function  __construct(protected PositionRepositoryInterface $positionRepository)
    {}

    // Mengambil seluruh data jabatan.
    public function getAllPositions(): Collection
    {
        return $this->positionRepository->getAll();
    }

    // Mencari jabatan berdasarkan ID.
    public function getPositionById(int $id): ?Position
    {
        return $this->positionRepository->find($id);
    }

    // Membuat data jabatan baru.
    public function createPosition(array $data): Position
    {
        return $this->positionRepository->create($data);
    }

    // Memperbarui data jabatan berdasarkan ID.
    public function updatePosition(int $id, array $data): ?Position
    {
        if (!$this->positionRepository->find($id)) {
            return null;
        }

        return $this->positionRepository->update($id, $data);
    }

    // Menghapus data jabatan berdasarkan ID.
    public function deletePosition(int $id): bool
    {
        if (!$this->positionRepository->find($id)) {
            return false;
        }

        return $this->positionRepository->delete($id);
    }
}
