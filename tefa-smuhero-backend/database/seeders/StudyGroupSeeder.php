<?php

namespace Database\Seeders;

use App\Enums\Academic\StatusEnum;
use App\Models\Academic\StudyGroup;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StudyGroupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    StudyGroup::create([
        'school_class_id' => 1,
        'semester_id' => 1,
        'capacity' => 36,
        'status' => StatusEnum::Active->value,
    ]);

    StudyGroup::create([
        'school_class_id' => 2,
        'semester_id' => 1,
        'capacity' => 36,
        'status' => StatusEnum::Active->value,
    ]);

    StudyGroup::create([
        'school_class_id' => 3,
        'semester_id' => 1,
        'capacity' => 36,
        'status' => StatusEnum::Active->value,
    ]);

    StudyGroup::create([
        'school_class_id' => 4,
        'semester_id' => 1,
        'capacity' => 36,
        'status' => StatusEnum::Active->value,
    ]);

    StudyGroup::create([
        'school_class_id' => 5,
        'semester_id' => 1,
        'capacity' => 36,
        'status' => StatusEnum::Active->value,
    ]);
}
}
