<?php

namespace App\Models\Academic;

use App\Enums\Academic\StatusEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TeacherPosition extends Model
{
    protected $table = 'teacher_positions';

    // Menentukan kolom yang boleh diisi melalui mass assignment.
    protected $fillable = [
        'teacher_id',
        'position_id',
        'assigned_at',
        'ended_at',
        'status'
    ];

    // Mengubah kolom tanggal menjadi objek tanggal.
    protected function casts(): array
    {
        return[
            'assigned_at' => 'date',
            'ended_at' => 'date',
            'status' => StatusEnum::class
        ];
    }

    // Mengambil data guru pemilik penugasan jabatan.
    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class);
    }

    // Mengambil data jabatan yang ditugaskan kepada guru.
    public function position(): BelongsTo
    {
        return $this->belongsTo(Position::class);
    }
}
