<?php

namespace App\Repositories\Academic;

use App\Interfaces\Repositories\Academic\TeacherPositionRepositoryInterface;
use App\Models\Academic\TeacherPosition;
use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Collection;

class TeacherPositionRepository extends BaseRepository implements TeacherPositionRepositoryInterface
{
    public function __construct()
    {
        parent::__construct(new TeacherPosition());
    }

    public function findActiveByTeacherAndPosition(int $teacherId, int $positionId): ?TeacherPosition
    {
        return $this->model
            ->newQuery()
            ->where('teacher_id', $teacherId)
            ->where('position_id', $positionId)
            ->where('status', 'active')
            ->first();
    }

    public function getByTeacherId(int $teacherId): Collection
    {
        return $this->model
            ->newQuery()
            ->with('position')
            ->where('teacher_id', $teacherId)
            ->latest('assigned_at')
            ->get();
    }
}
