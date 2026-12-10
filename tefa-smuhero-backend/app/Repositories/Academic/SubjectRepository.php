<?php

namespace App\Repositories\Academic;

use App\Interfaces\Repositories\Academic\SubjectRepositoryInterface;
use App\Models\Academic\Subject;
use App\Repositories\BaseRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

// Repository khusus untuk mengelola data Subject.
class SubjectRepository extends BaseRepository implements SubjectRepositoryInterface
{
    // Menghubungkan BaseRepository dengan model Subject.
    public function __construct()
    {
        parent::__construct(new Subject());
    }

    // Mengambil data Subject dengan pagination.
    public function paginate(int $perPage = 10): LengthAwarePaginator
    {
        return $this->model->newQuery()->paginate($perPage);
    }
}
