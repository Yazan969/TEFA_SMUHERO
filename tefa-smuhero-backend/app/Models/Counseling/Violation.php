<?php

namespace App\Models\Counseling;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Violation extends Model
{
    protected $fillable = [
        'name',
        'violation_points',
        'category',
    ];

    protected function casts(): array
    {
        return [
            'violation_points' => 'integer',
        ];
    }

    public function counselingNotes(): HasMany
    {
        return $this->hasMany(CounselingNote::class);
    }
}
