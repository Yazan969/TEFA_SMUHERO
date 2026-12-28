<?php

namespace App\Services\Academic;

use App\Enums\Academic\AcademicYearStatus;
use App\Interfaces\Repositories\Academic\AcademicYearRepositoryInterface;
use App\Models\Academic\AcademicYear;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class AcademicYearService
{
    // Menerima repository melalui dependency injection.
    public function __construct(
        protected AcademicYearRepositoryInterface $academicYearRepository
    ) {}

    // Mengambil seluruh data tahun ajaran.
    public function getAllAcademicYears(): Collection
    {
        return $this->academicYearRepository->getAll();
    }

    // Mencari tahun ajaran berdasarkan ID.
    public function getAcademicYearById(int $id): ?AcademicYear
    {
        return $this->academicYearRepository->find($id);
    }

    // Membuat tahun ajaran baru.
    public function createAcademicYear(array $data): AcademicYear
    {
        // Tahun ajaran baru otomatis berstatus inactive.
        $data['status'] = AcademicYearStatus::Inactive;

        return $this->academicYearRepository->create($data);
    }

    // Memperbarui tahun ajaran berdasarkan ID.
    public function updateAcademicYear(int $id, array $data): ?AcademicYear
    {
        // Memastikan tahun ajaran tersedia sebelum diperbarui
        if (!$this->academicYearRepository->find($id)) {
            return null;
        }

        return $this->academicYearRepository->update($id, $data);
    }

    // Menghapus tahun ajaran berdasarkan ID.
    public function deleteAcademicYear(int $id): ?bool
    {
        // Memastikan tahun ajaran tersedia sebelum dihapus.
        $academicYear = $this->academicYearRepository->find($id);

        if (!$academicYear) {
            return null;
        }

        // memeriksa apakah tahun ajaran masih memiliki semester
        if ($academicYear->semesters()->exists()) {
            return false;
        }

        return $this->academicYearRepository->delete($id);
    }

    // Mengaktifkan tahun ajaran sesuai ID.
    public function activateAcademicYear(int $id): ?AcademicYear
    {
        return DB::transaction(function () use ($id) {
            
            // Memastikan tahun ajaran tersedia.
            $academicYear = $this->academicYearRepository->find($id);

            if (!$academicYear) {
                return null;
            }

            // Menonaktifkan tahun ajaran lain yang masih aktif
            foreach ($this->academicYearRepository->getAll() as $year) {
                if (
                    $year->id !== $id &&
                    $year->status === AcademicYearStatus::Active
                ) {
                    $this->academicYearRepository->update(
                        $year->id,
                        ['status' => AcademicYearStatus::Inactive]
                    );
                }
            }

            // Mengaktifkan tahun ajaran yang dipilih.
            return $this->academicYearRepository->update(
                $id,
                ['status' => AcademicYearStatus::Active]
            );
        });
    }
}