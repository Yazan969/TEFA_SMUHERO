<?php

namespace App\Models\Academic;

use Illuminate\Database\Eloquent\Model;

// Model yang merepresentasikan tabel school_classes.
class SchoolClass extends Model
{
    // Menentukan nama tabel yang digunakan oleh Model.
    protected $table = 'school_classes';

    // Menentukan kolom yang boleh diisi melalui mass assignment.
    protected $fillable = [
        'grade_level',
        'major_id',
        'class_number',
        'status'
    ];

    //tidak ada relationship method 'major_id' karna tidak diperlukan
}
