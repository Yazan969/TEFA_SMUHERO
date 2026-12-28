<?php

namespace App\Models\Academic;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// model yang mempresentasikan tabel school_classes.
class SchoolClass extends Model
{

    protected $table = 'school_classes';

    // kolom yang diisi melalui mass assingment
    protected $fillable = [
        'grade_level',
        'major_id',
        'class_number',
        'status',
    ];

    // relasi:satu kelas dimiliki oleh satu jurusan
    public function major(): BelongsTo
    {
        return $this->belongsTo(Major::class, 'major_id');
    }
}
