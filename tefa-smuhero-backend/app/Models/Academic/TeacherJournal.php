<?php

namespace App\Models\Academic;

use App\Enums\Academic\StatusEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Override;

class TeacherJournal extends Model
{
    protected $table = 'teacher_journals';

    protected $fillable = [
        'schedule_id',
        'date',
        'activity_title',
        'activity_detail',
        'notes',
        'status'
    ];

    protected function casts()
    {
        return [
            'status' => StatusEnum::class
        ];
    }

    public function schedule(): BelongsTo
    {
        return $this->BelongsTo(Schedule::class);
    }
}
