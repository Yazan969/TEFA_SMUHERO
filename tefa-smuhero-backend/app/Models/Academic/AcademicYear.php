<?php

namespace App\Models\Academic;

use App\Enums\Academic\AcademicYearStatus;
use Illuminate\Database\Eloquent\Model;

// Model yang mempresentasikan tabel academic_years.
class AcademicYear extends Model
{
    // Menentukan nama tabel yang digunakan oleh Model,
    protected $table = 'academic_years';

    // Menentukan kolom yang boleh diisi melalui mass assignment.
    protected $fillable = [
        'start_date',
        'end_date',
        'status'
    ];

    // Mengubah atribut status menjadi Enum AcademicYearStatus secara otomatis.
    protected $casts = [
        'status' => AcademicYearStatus::class,
    ];
}