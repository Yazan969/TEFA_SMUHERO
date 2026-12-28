<?php

namespace App\Models\Academic;

use App\Enums\Academic\AcademicYearStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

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
    protected function casts()
    {
        return[
            'status' => AcademicYearStatus::class
        ];
    }

    // mengambil seluruh data semester
    public function semesters(): HasMany
    {
        return $this->hasMany(Semester::class, 'academic_year_id');
    }
}