<?php

namespace App\Interfaces\Repositories\Counseling;

use App\Interfaces\Base\BaseInterface;
use App\Models\Counseling\CounselingNote;
use Illuminate\Database\Eloquent\Collection;

interface CounselingNoteRepositoryInterface extends BaseInterface
{
    public function getAllWithRelations(): Collection;

    public function getAllByTeacherWithRelations(int $teacherId): Collection;

    public function findWithRelations(int $id): ?CounselingNote;

    public function findByTeacherWithRelations(
        int $id,
        int $teacherId
    ): ?CounselingNote;
}
