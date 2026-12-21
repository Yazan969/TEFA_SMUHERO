<?php

namespace App\Interfaces\Repositories\Academic;

use App\Interfaces\Base\BaseInterface;
use App\Models\Academic\TeacherPosition;
use Illuminate\Database\Eloquent\Collection;

interface TeacherPositionRepositoryInterface extends BaseInterface
{
    public function findActiveByTeacherAndPosition(int $teacherId, int $positionId): ?TeacherPosition;

    public function getByTeacherId(int $teacherId): Collection;
}
