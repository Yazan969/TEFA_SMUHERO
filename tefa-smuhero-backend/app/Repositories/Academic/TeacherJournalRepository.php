<?php

namespace App\Repositories\Academic;

use App\Interfaces\Repositories\Academic\TeacherJournalRepositoryInterface;
use App\Models\Academic\TeacherJournal;
use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use Override;

class TeacherJournalRepository extends BaseRepository implements TeacherJournalRepositoryInterface
{
    public function __construct()
    {
        parent::__construct(new TeacherJournal);
    }

public function getAllTeacherJournalsByTeacherId(int|string $id): LengthAwarePaginator
{
    $query = $this->model->newQuery()
        ->with(['schedule'])
        ->whereHas('schedule.subjectTeacher', function ($q) use ($id): void {
            $q->where('teacher_id', $id);
        });

    return $query
        ->latest('date')
        ->paginate(15);
}
}