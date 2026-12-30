<?php

namespace App\Models\Academic;

use App\Enums\Academic\StatusEnum;
use Illuminate\Database\Eloquent\Model;
use Override;

class TeacherJournal extends Model
{
    protected $table = 'teacher_journals';

    protected $fillable = [
        'schedule_id',
        'date',
        'activity_title',
        'notes',
        'status'
    ];

    protected function casts()
    {
        return [
            'status' => StatusEnum::class
        ];
    }
}
