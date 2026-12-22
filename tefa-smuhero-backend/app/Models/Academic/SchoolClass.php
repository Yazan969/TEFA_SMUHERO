<?php

namespace App\Models\Academic;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


// model yang mempresentasika table School_classes.
class SchoolClass extends Model
{
    // menentukan kolomyang boleh diisi nelalui mass assingment
    protected $fillable = [
        'grade_level',
        'major_id',
    ];

    // relasi: satu kelas dimiliki oleh satu jurusan.
    public function major(): BelongsTo
    {
        return $this->belongsTo(Major::class, 'major_id');
    }
}