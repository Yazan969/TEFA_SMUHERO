<?php

namespace App\Models\Academic;

use App\Enums\Academic\StatusEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SubjectTeacher extends Model
{
    protected $table = 'subject_teachers';

    //
    protected $fillable = [
        'teacher_id',
        'study_group_id',
        'subject_id',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'status' => StatusEnum::class
        ];
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class);
    }

    public function studyGroup(): BelongsTo
    {
        return $this->belongsTo(StudyGroup::class);
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(subject::class);
    }
}
