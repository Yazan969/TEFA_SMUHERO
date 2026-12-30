<?php

namespace App\Models\Academic;

use App\Enums\Academic\StatusEnum;
use Illuminate\Database\Eloquent\Model;
use App\Models\Academic\AcademicYear;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Semester extends Model
{
    protected $table = 'semesters';

    protected $fillable = [
        'academic_year_id',
        'name',
        'status'
    ];

    protected function casts()
    {
        return [
            'status' => StatusEnum::class
        ];
    }

     // Mengambil tahun ajaran yang dimiliki semester.
    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }
}
