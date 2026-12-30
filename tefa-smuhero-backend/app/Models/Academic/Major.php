<?php

namespace App\Models\Academic;

use App\Enums\Academic\StatusEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Major extends Model
{
    // nama tabel yang digunakan
    protected $table = 'majors';

    // kolom yang boleh diisi melalui mass assigment.
    protected $fillable = [
        'major_name',
        'status',
    ];

    protected function casts()
    {
        return [
            'status' => StatusEnum::class
        ];
    }

    // relasi: satu jurusan dapat memiliki banyak kelas.
    public function schoolClasses(): HasMany
    {
        return $this->hasMany(SchoolClass::class, 'major_id');
    }
}
