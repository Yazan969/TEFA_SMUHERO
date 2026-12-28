<?php

namespace App\Models\Academic;

use App\Enums\Academic\GenderEnum;
use App\Enums\Academic\StatusEnum;
use App\Models\Counseling\CounselingNote;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    protected $table = 'students';

    protected $fillable = [
        'student_number',
        'national_student_number',
        'name',
        'gender',
        'birth_place',
        'birth_date',
        'address',
        'phone_number',
        'parent_name',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'gender' => GenderEnum::class,
            'status' => StatusEnum::class
        ];
    }

    public function studentScores(): HasMany
    {
        return $this->hasMany(StudentScore::class);
    }

    public function counselingNotes(): HasMany
    {
        return $this->hasMany(CounselingNote::class);
    }
}
