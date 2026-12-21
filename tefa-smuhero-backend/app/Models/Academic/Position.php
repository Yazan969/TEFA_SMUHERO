<?php

namespace App\Models\Academic;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Position extends Model
{
    protected $table = 'positions';

        // Menentukan kolom yang boleh diisi melalui mass assignment.
    protected $fillable = [
        'name',
        'code',
        'description',
    ];

    // Mengambil seluruh riwayat penugasan guru pada jabatan ini.
    public function teacherPositions(): HasMany
    {
        return $this->hasMany(TeacherPosition::class);
    }

    // Mengambil seluruh guru yang pernah memiliki jabatan ini.
    public function teachers(): BelongsToMany
    {
        return $this->belongsToMany(
            Teacher::class,
            'teacher_positions'
        )-> withPivot([
            'id',
            'assigned_at',
            'ended_at',
            'status',
        ])->withTimestamps();
    }
}
