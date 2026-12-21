<?php

namespace App\Models\Academic;

use App\Enums\Academic\StatusEnum;
use Illuminate\Database\Eloquent\Model;
use Override;

class Semester extends Model
{
    protected $table = 'semesters';

    protected $fillable = [
        'academic_year_id',
        'name',
        'status'
    ];

    #[Override]
    public function casts()
    {
        return[
            'status' => StatusEnum::class
        ];
    }
}
