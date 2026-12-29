<?php

namespace Database\Seeders;

use App\Enums\Academic\StatusEnum;
use App\Models\Academic\SchoolClass;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ClassSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    SchoolClass::create([
        'grade_level' => 'X',
        'major_id' => 1,
        'class_number' => 1,
        'status' => StatusEnum::Active->value,
    ]);

    SchoolClass::create([
        'grade_level' => 'X',
        'major_id' => 1,
        'class_number' => 2,
        'status' => StatusEnum::Active->value,
    ]);

    SchoolClass::create([
        'grade_level' => 'XI',
        'major_id' => 1,
        'class_number' => null,
        'status' => StatusEnum::Active->value,
    ]);

    SchoolClass::create([
        'grade_level' => 'XII',
        'major_id' => 1,
        'class_number' => null,
        'status' => StatusEnum::Active->value,
    ]);

    SchoolClass::create([
        'grade_level' => 'X',
        'major_id' => 2,
        'class_number' => 1,
        'status' => StatusEnum::Active->value,
    ]);

    SchoolClass::create([
        'grade_level' => 'XI',
        'major_id' => 2,
        'class_number' => null,
        'status' => StatusEnum::Active->value,
    ]);

    SchoolClass::create([
        'grade_level' => 'XII',
        'major_id' => 2,
        'class_number' => 2,
        'status' => StatusEnum::Active->value,
    ]);

    SchoolClass::create([
        'grade_level' => 'X',
        'major_id' => 3,
        'class_number' => null,
        'status' => StatusEnum::Active->value,
    ]);

    SchoolClass::create([
        'grade_level' => 'XI',
        'major_id' => 3,
        'class_number' => 1,
        'status' => StatusEnum::Active->value,
    ]);

    SchoolClass::create([
        'grade_level' => 'XII',
        'major_id' => 3,
        'class_number' => null,
        'status' => StatusEnum::Active->value,
    ]);
}


}
