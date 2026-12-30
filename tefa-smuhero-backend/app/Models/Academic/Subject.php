<?php

namespace App\Models\Academic;

use App\Enums\Academic\StatusEnum;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Subject extends Model
{
    // Menentukan nama tabel yang digunakan oleh model.
    protected $table = 'subjects';

    // Menentukan kolom yang boleh diisi melalui mass assignment.
    protected $fillable = [
        'code',
        'name',
        'category',
        'status',
    ];

    protected function casts()
    {
        return [
            'status' => StatusEnum::class
        ];
    }

    public function activeSubject(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    // Mengambil seluruh riwayat pengampu mata pelajaran.
    public function subjectTeachers(): HasMany
    {
        return $this->hasMany(SubjectTeacher::class);
    }
}
