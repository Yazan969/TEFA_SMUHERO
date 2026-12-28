<?php

namespace App\Models\Academic;

use Illuminate\Database\Eloquent\Model;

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
}
