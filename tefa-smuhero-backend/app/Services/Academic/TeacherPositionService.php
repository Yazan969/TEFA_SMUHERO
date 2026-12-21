<?php

namespace App\Services\Academic;

use App\Interfaces\Repositories\Academic\TeacherPositionRepositoryInterface;
use App\Models\Academic\Position;
use App\Models\Academic\Teacher;
use App\Models\Academic\TeacherPosition;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TeacherPositionService
{
    // Menghubungkan Service dengan TeacherPositionRepository.
    public function __construct(protected TeacherPositionRepositoryInterface $teacherPositionRepository)
    {}

    // Menetapkan jabatan kepada guru.
    public function assignPosition(array $data): TeacherPosition
    {
        return DB::transaction(function () use ($data){

            // Memastikan guru tersedia dan mengunci data guru selama transaksi.
            $teacher = Teacher::query()
                ->lockForUpdate()
                ->find($data['teacher_id']);

            if (!$teacher) {
                throw ValidationException::withMessages([
                    'teacher_id' => 'Guru Tidak Ditemukan'
                ]);
            }

             // Memastikan jabatan tersedia.
            if (!Position::query()->find($data['position_id'])) {
                throw ValidationException::withMessages([
                    'position_id' => 'Jabatan Tidak Ditemukan.',
                ]);
            }

            // Mencegah guru memiliki jabatan aktif yang sama.
            $activeAssignment = $this->teacherPositionRepository
                ->findActiveByTeacherAndPosition(
                $data['teacher_id'],
                $data['position_id']
                );

            if ($activeAssignment) {
                throw ValidationException::withMessages([
                    'position_id' => 'Guru Sudah Memiliki Jabatan Aktif Ini'
                ]);
            }

            // Menyimpan penugasan baru.
            $assignment = $this->teacherPositionRepository->create([
                'teacher_id' => $data['teacher_id'],
                'position_id' => $data['position_id'],
                'assigned_at' => $data['assigned_at'] ?? now()->toDateString(),
                'ended_at' => null,
                'status' => 'active',
            ]);

            return $assignment;
        });
    }

    // Mengambil riwayat jabatan berdasarkan ID guru.
    public function getTeacherPositionHistory(int $teacherId)
    {
        // Memastikan guru tersedia.
        if (!Teacher::query()->find($teacherId)) {
            return null;
        }

        return $this->teacherPositionRepository->getByTeacherId($teacherId);
    }

    // Mengakhiri penugasan jabatan guru.
    public function endAssignment(int $assignmentId, ?string $endedAt = null): ?TeacherPosition
    {
        return DB::transaction(function () use ($assignmentId, $endedAt) {

            // Mencari data penugasan.
            $assignment = $this->teacherPositionRepository->find($assignmentId);

            if (!$assignment instanceof TeacherPosition) {
                return null;
            }

            // Mengunci data guru selama proses berlangsung.
            Teacher::query()
                ->lockForUpdate()
                ->findOrFail($assignment->teacher_id);

            // Mengambil ulang data penugasan dengan penguncian.
            $assignment = TeacherPosition::query()
                ->lockForUpdate()
                ->findOrFail($assignmentId);

            // Memastikan penugasan masih aktif.
            if ($assignment->status !== 'active') {
                throw ValidationException::withMessages([
                    'status' => 'Penugasan Jabatan Sudah Tidak Aktif',
                ]);
            }

            // Menyimpan perubahan status penugasan.
            return $this->teacherPositionRepository->update($assignmentId, [
                'ended_at' => $endedAt ?? now()->toDateString(),
                'status' => 'inactive',
            ]);
        });
    }

    // Mengaktifkan kembali penugasan jabatan yang sudah berakhir.
    public function reactivateAssigment(int $assignmentId): ?TeacherPosition
    {
        return DB::transaction(function () use ($assignmentId){

            // Mencari data penugasan.
            $assignment = $this->teacherPositionRepository->find($assignmentId);

            if (!$assignment instanceof TeacherPosition) {
                return null;
            }

            // Mengunci data guru selama proses berlangsung.
            Teacher::query()
                ->lockForUpdate()
                ->findOrFail($assignment->teacher_id);

            // Mengambil ulang data penugasan dengan penguncian.
            $assignment = TeacherPosition::query()
                ->lockForUpdate()
                ->findOrFail($assignmentId);

            // Memastikan penugasan sudah berakhir.
            if ($assignment->status !== 'inactive') {
                throw ValidationException::withMessages([
                    'status' => 'Penugasan Ini Masih Aktif',
                ]);
            }

            // Memeriksa apakah guru memiliki jabatan aktif yang sama.
            $activeAssignment = $this->teacherPositionRepository
                ->findActiveByTeacherAndPosition(
                    $assignment->teacher_id,
                    $assignment->position_id,
                );

            if ($activeAssignment) {
                throw ValidationException::withMessages([
                    'position_id' => 'Guru Sudah Memiliki Jabatan Aktif Ini',
                ]);
            }

            // Mengaktifkan kembali penugasan dan menghapus tanggal akhir.
            return $this->teacherPositionRepository->update($assignmentId,[
                'ended_at' => null,
                'status' => 'active',
            ]);
        });
    }
}

