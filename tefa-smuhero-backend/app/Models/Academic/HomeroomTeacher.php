<?php

namespace App\Models\Academic;

use App\Enums\Academic\StatusEnum;
use Illuminate\Database\Eloquent\Model;
use Override;

class HomeroomTeacher extends Model
{
    protected $table = 'homeroom_teachers';

    protected $fillable = [
        'teacher_id',
        'study_group_id',
        'assigned_date',
        'ended_date',
        'status'
    ];

    protected function casts()
    {
        return [
            'status' => StatusEnum::class
        ];
    }
}
