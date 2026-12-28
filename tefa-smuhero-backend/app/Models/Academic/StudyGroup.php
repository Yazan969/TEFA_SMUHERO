<?php

namespace App\Models\Academic;

use App\Enums\Academic\StatusEnum;
use Illuminate\Database\Eloquent\Model;
use Override;

class StudyGroup extends Model
{
    protected $table = 'study_groups';

    protected $fillable = [
        'school_class_id',	
        'semester_id',
        'capacity',
        'status'	
    ];

    protected function casts()
    {
        return [
            'status' => StatusEnum::class
        ];
    }

    //Butuh eloquent relasi
}
