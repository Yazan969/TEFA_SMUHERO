<?php
namespace App\Interfaces\Repositories\Academic;

use App\Interfaces\Base\BaseInterface;
use Illuminate\Pagination\LengthAwarePaginator;

interface TeacherJournalRepositoryInterface extends BaseInterface
{
    public function getAllTeacherJournalsByTeacherId(int|string $id);
}