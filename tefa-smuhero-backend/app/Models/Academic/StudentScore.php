<?php

namespace App\Models\Academic;

use App\Models\Assessment\AssessmentComponent;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentScore extends Model
{
    protected $table = 'student_scores';

    protected $fillable = [
        'student_id',
        'assessment_component_id',
        'score',
        'notes',
        'date',
    ];

    protected function casts(): array
    {
        return [
            'score' => 'decimal:2',
            'date' => 'date',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function assessmentComponent(): BelongsTo
    {
        return $this->belongsTo(AssessmentComponent::class);
    }
}
