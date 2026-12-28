<?php

namespace App\Models\Counseling;

use App\Enums\Academic\StatusEnum;
use App\Models\Academic\Student;
use App\Models\Academic\Teacher;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CounselingNote extends Model
{
    protected $fillable = [
        'student_id',
        'violation_id',
        'teacher_id',
        'date',
        'notes',
        'follow_up_action',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'status' => StatusEnum::class
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function violation(): BelongsTo
    {
        return $this->belongsTo(Violation::class);
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class);
    }
}
