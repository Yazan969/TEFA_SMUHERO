<?php

namespace App\Repositories\Academic;

use App\Enums\Academic\StatusEnum;
use App\Interfaces\Repositories\Academic\SubjectTeacherRepositoryInterface;
use App\Models\Academic\SubjectTeacher;
use App\Repositories\BaseRepository;


class SubjectTeacherRepository extends BaseRepository implements SubjectTeacherRepositoryInterface
{

    public function __construct()
    {
        parent::__construct(new SubjectTeacher());
    }

    public function findActiveByGroupAndSubject(int $studyGroupId, int $subjectId): ?SubjectTeacher
    {
        return SubjectTeacher::query()
            ->where('study_group_id', $studyGroupId)
            ->where('subject_id', $subjectId)
            ->where('status', StatusEnum::Active->value)
            ->first();
    }


    public function deactivateActiveByGroupAndSubject(int $studyGroupId, int $subjectId): int
    {
        return SubjectTeacher::query()
            ->where('study_group_id', $studyGroupId)
            ->where('subject_id', $subjectId)
            ->where('status', StatusEnum::Active->value)
            ->update([
                'status' => StatusEnum::Inactive->value
            ]);
    }
}
