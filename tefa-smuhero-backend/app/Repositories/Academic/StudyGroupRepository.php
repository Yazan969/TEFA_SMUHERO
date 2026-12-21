<?php
namespace App\Repositories\Academic;



use App\Interfaces\Repositories\Academic\StudyGroupRepositoryInterface;
use App\Models\StudyGroup;
use App\Repositories\BaseRepository;

class StudyGroupRepository extends BaseRepository implements StudyGroupRepositoryInterface
{
    public function __construct()
    {
        return parent::__construct(new StudyGroup());
    }
}
