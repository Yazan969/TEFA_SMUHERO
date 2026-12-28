<?php

namespace Database\Seeders;

use App\Enums\Academic\StatusEnum;
use App\Models\Academic\HomeroomTeacher;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class HomeroomTeacherSeeder extends Seeder
{
    //sebenarnya bisa ambil date dari academicYears
    public function run(): void
    {
        HomeroomTeacher::create([
            'teacher_id' => 1,
            'study_group_id' => 1,
            'capasity' => 30,
            'assigned_date' => '2022-07-01',
            'ended_date' => '2022-07-01',
            'status' => StatusEnum::Active->value
        ]);
        HomeroomTeacher::create([
            'teacher_id' => 2,
            'study_group_id' => 2,
            'capasity' => 30,
            'assigned_date' => '2022-07-01',
            'ended_date' => '2022-07-01',
            'status' => StatusEnum::Active->value
        ]);
        HomeroomTeacher::create([
            'teacher_id' => 3,
            'study_group_id' => 3,
            'capasity' => 30,
            'assigned_date' => '2022-07-01',
            'ended_date' => '2022-07-01',
            'status' => StatusEnum::Active->value
        ]);
        HomeroomTeacher::create([
            'teacher_id' => 4,
            'study_group_id' => 4,
            'capasity' => 30,
            'assigned_date' => '2022-07-01',
            'ended_date' => '2022-07-01',
            'status' => StatusEnum::Active->value
        ]);
        HomeroomTeacher::create([
            'teacher_id' => 5,
            'study_group_id' => 5,
            'capasity' => 30,
            'assigned_date' => '2022-07-01',
            'ended_date' => '2022-07-01',
            'status' => StatusEnum::Active->value
        ]);
    }
}
