<?php
namespace App\Repositories\Academic;

use App\Interfaces\Repositories\Academic\HomeroomTeacherRepositoryInterface;
use App\Models\Academic\HomeroomTeacher;
use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Model;
use Override;

class HomeroomTeacherRepository extends BaseRepository implements HomeroomTeacherRepositoryInterface
{
    public function __construct()
    {
        parent::__construct(new HomeroomTeacher());
    }
}