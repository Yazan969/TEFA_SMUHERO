<?php

namespace App\Models\Academic;

use Illuminate\Database\Eloquent\Model;

class StudyGroup extends Model
{
    protected $table = 'study_groups';

    protected $fillable = [
        'school_class_id',	
        'semester_id',
        'capacity',
        'status'	
    ];

    //Butuh eloquent relasi
}
