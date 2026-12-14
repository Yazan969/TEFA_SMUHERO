<?php

namespace App\Repositories\Academic;

use App\Interfaces\Repositories\Academic\PositionRepositoryInterface;
use App\Models\Academic\Position;
use App\Repositories\BaseRepository;


class PositionRepository extends BaseRepository implements PositionRepositoryInterface
{
    // Menghubungkan BaseRepository dengan model Position.
    public function __construct()
    {
        parent::__construct(new Position());
    }
}
