<?php

namespace App\Services\Academic;

use App\Enums\Academic\StatusEnum;
use App\Interfaces\Repositories\Academic\SubjectTeacherRepositoryInterface;
use App\Models\Academic\SubjectTeacher;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SubjectTeacherService
{
    public function __construct(protected SubjectTeacherRepositoryInterface $subjectTeacherRepository) {}

    public function getAllSubjectTeachers(): Collection
    {
        return $this->subjectTeacherRepository->getAll();
    }

    public function getSubjectTeacherById(int|string $id): ?SubjectTeacher
    {
        return $this->subjectTeacherRepository->find($id);
    }

    public function createSubjectTeacher(array $data): SubjectTeacher
    {
        return DB::transaction(function () use ($data) {
            $activeTeacher = $this->subjectTeacherRepository
                ->findActiveByGroupAndSubject(
                    $data['study_group_id'],
                    $data['subject_id']
                );

            if ($activeTeacher) {
                throw ValidationException::withMessages([
                    'subject_id' => [
                        'Mata pelajaran pada rombel ini sudah memiliki pengmapu aktif'
                    ],
                ]);
            }

            $data['status'] = StatusEnum::Active->value;

            return $this->subjectTeacherRepository->create($data);
        });
    }

    public function replaceSubjectTeacher(int $studyGroupId, int $subjectId, int $newTeacherId): SubjectTeacher
    {
        return DB::transaction(function () use ($studyGroupId, $subjectId, $newTeacherId) {
            $activeTeacher = $this->subjectTeacherRepository
                ->findActiveByGroupAndSubject(
                    $studyGroupId,
                    $subjectId
                );

            if (!$activeTeacher) {
                throw ValidationException::withMessages([
                    'teacher_id' => [
                        'Tidak ditemukan pengampu aktif untuk rombel dan mata pelajaran ini'
                    ],
                ]);
            }

            if ((int) $activeTeacher->teacher_id === $newTeacherId) {
                return $activeTeacher;
            }

            $this->subjectTeacherRepository
                ->deactivateActiveByGroupAndSubject(
                    $studyGroupId,
                    $subjectId
                );

            return $this->subjectTeacherRepository->create([
                'teacher_id' => $newTeacherId,
                'study_group_id' => $studyGroupId,
                'subject_id' => $subjectId,
                'status' =>StatusEnum::Active->value,
            ]);
        });
    }
}
