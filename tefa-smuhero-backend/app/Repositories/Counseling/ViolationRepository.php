<?php

namespace App\Repositories\Counseling;

use App\Interfaces\Repositories\Counseling\ViolationRepositoryInterface;
use App\Models\Counseling\Violation;
use App\Repositories\BaseRepository;

class ViolationRepository extends BaseRepository implements ViolationRepositoryInterface
{
    public function __construct()
    {
        parent::__construct(new Violation());
    }
}
