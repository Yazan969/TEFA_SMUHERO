<?php

namespace App\Models;

use App\Enums\Academic\StatusEnum;
use App\Models\Academic\Teacher;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles, HasApiTokens;

    protected $guard_name = 'web';

    protected $fillable = [
        'name',
        'email',
        'password',
        'status',
        'profile_completed_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'profile_completed_at' => 'datetime',
            'password' => 'hashed',
            'status' => StatusEnum::class
        ];
    }

    // Mengambil profil guru yang terhubung dengan akun pengguna.
    public function teacher(): HasOne
    {
        return $this->hasOne(Teacher::class);
    }


}
