<?php

namespace App\Models\Academic;

use App\Enums\Academic\StatusEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StudyGroup extends Model
{
    protected $table = 'study_groups';

    protected $fillable = [
        'school_class_id',
        'semester_id',
        'capacity',
        'status'
    ];


    // Mengambil seluruh riwayat pengampu pada rombel.
    public function subjectTeachers(): HasMany
    {
        return $this->hasMany(SubjectTeacher::class);
    }
    
    protected function casts()
    {
        return [
            'status' => StatusEnum::class
        ];
    }

    //Butuh eloquent relasi
}
