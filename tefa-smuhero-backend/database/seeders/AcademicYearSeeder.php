<?php

namespace Database\Seeders;

use App\Models\Academic\AcademicYear;
use App\Enums\Academic\AcademicYearStatus;
use Illuminate\Database\Seeder;

class AcademicYearSeeder extends Seeder
{
    public function run(): void
    {
        // Data tahun ajaran untuk pengujian.
        AcademicYear::firstOrCreate(
            [
                'start_date' => '2026-07-01',
                'end_date' => '2027-06-30',
            ],
            [
                'status' => AcademicYearStatus::Active,
            ]
        );
    }
}
