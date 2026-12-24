<?php

namespace App\Repositories\Academic;

use App\Interfaces\Repositories\Academic\MajorRepositoryInterface;
use App\Models\Academic\Major;
use App\Repositories\BaseRepository;


// repository khusus untuk mengelola jurusan
class MajorRepository extends BaseRepository implements
MajorRepositoryInterface
{
    // menghubungkan baserepository dengan model major
    public function __construct()
    {
        parent::__construct(new Major());
    }
}