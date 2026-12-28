<?php

namespace Database\Seeders;

use App\Enums\Academic\StatusEnum;
use App\Models\Academic\AcademicYear;
use App\Models\Academic\Semester;
use Illuminate\Database\Seeder;

class SemesterSeeder extends Seeder
{
    public function run(): void
    {
        Semester::insert([
            [
                'academic_year_id' => 1,
                'name' => 'Ganjil',
                'status' => StatusEnum::Inactive->value,
            ],
            [
                'academic_year_id' => 1,
                'name' => 'Genap',
                'status' => StatusEnum::Inactive->value,
            ],
            [
                'academic_year_id' => 2,
                'name' => 'Ganjil',
                'status' => StatusEnum::Inactive->value,
            ],
            [
                'academic_year_id' => 2,
                'name' => 'Genap',
                'status' => StatusEnum::Inactive->value,
            ],
            [
                'academic_year_id' => 3,
                'name' => 'Ganjil',
                'status' => StatusEnum::Inactive->value,
            ],
            [
                'academic_year_id' => 3,
                'name' => 'Genap',
                'status' => StatusEnum::Inactive->value,
            ],
        ]);
    }
}
