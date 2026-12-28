<?php

namespace App\Models\Academic;

use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    protected $table = 'schedules';


    protected $fillable = [
        'subject_teacher_id',
        'day',
        'start_time',
        'end_time',
        'room',
        'status',
    ];
}