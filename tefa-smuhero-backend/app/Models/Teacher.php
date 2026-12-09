<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Teacher extends Model
{
    protected $table = 'teachers';

    public $timestamps = true;

    protected $fillable = [
        'user_id',
        'employee_number',
        'name',
        'gender',
        'birth_place',  
        'birth_date',
        'phone_number',
        'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}