<?php

namespace App\Repositories\Academic;

use App\Enums\Academic\StatusEnum;
use App\Interfaces\Repositories\Academic\SemesterRepositoryInterface;
use App\Models\Academic\Semester;
use App\Repositories\BaseRepository;
use Override;

// Repository khusus untuk mengelola data kelas.
class SemesterRepository extends BaseRepository implements SemesterRepositoryInterface
{
    // Menghubungkan BaseRepository dengan model SchoolClass.
    public function __construct()
    {
        parent::__construct(new Semester());
    }
    public function inactivateOtherSemester(int|string $id)
    {
        return Semester::query()
        ->where('id', '!=', $id)
        ->where('status', StatusEnum::Active->value)
        ->update(['status' => StatusEnum::Inactive->value]);
    }
}