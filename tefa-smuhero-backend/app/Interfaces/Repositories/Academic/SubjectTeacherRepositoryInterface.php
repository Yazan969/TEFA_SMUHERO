<?php

namespace App\Interfaces\Repositories\Academic;

use App\Interfaces\Base\BaseInterface;
use App\Models\Academic\SubjectTeacher;

interface SubjectTeacherRepositoryInterface extends BaseInterface
{
    public function findActiveByGroupAndSubject( int $studyGroupId, int $subjectId): ?SubjectTeacher;

    public function deactivateActiveByGroupAndSubject( int $studyGroupId, int $subjectId): int;
}
