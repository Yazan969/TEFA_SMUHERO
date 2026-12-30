<?php

namespace App\Models\Academic;

use App\Enums\Academic\StatusEnum;
use App\Models\User;
use App\Enums\Auth\UserStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

//perlu konfirmasi kebutuhan
class Teacher extends Model
{
    protected $table = 'teachers';

    // Menentukan kolom yang boleh diisi melalui mass assignment.
    protected $fillable = [
        'user_id',
        'employee_number',
        'name',
        'gender',
        'birth_place',
        'birth_date',
        'phone_number',
        'status',
    ];

    // Mengubah birth_date menjadi objek tanggal.
    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'status' => StatusEnum::class
        ];
    }

    // Mengambil akun pengguna yang terhubung dengan guru.
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Mengambil seluruh riwayat penugasan jabatan guru.
    public function teacherPositions(): HasMany
    {
        return $this->hasMany(TeacherPosition::class);
    }

    // Mengambil seluruh riwayat pengampu mata pelajaran guru.
    public function subjectTeachers(): HasMany
    {
        return $this->hasMany(SubjectTeacher::class);
    }

    //Mengambil seluruh jabatan yang dimiliki atau pernah dimiliki guru.
    public function positions(): BelongsToMany
    {
        return $this->belongsToMany(
            Position::class,
            'teacher_positions'
        )->withPivot([
            'id',
            'assigned_at',
            'ended_at',
            'status'
        ])->withTimestamps();
    }

    // Mengambil jabatan guru yang masih berstatus aktif.
    public function activePositions(): BelongsToMany
    {
        return $this->positions()->wherePivot('status', 'active');
    }
}
