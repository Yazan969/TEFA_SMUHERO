<?php

namespace Database\Seeders;

use App\Models\Academic\AcademicYear;
use App\Models\Academic\Semester;
use Illuminate\Database\Seeder;

class SemesterSeeder extends Seeder
{
    public function run(): void
    {
        // Mengambil tahun ajaran yang sudah dibuat.
        $academicYear = AcademicYear::whereDate(
            'start_date',
            '2026-07-01'
        )->whereDate(
            'end_date',
            '2027-06-30'
        )->first();

        // Berhenti jika tahun ajaran belum tersedia.
        if (!$academicYear) {
            return;
        }

        // Data semester tahun ajaran 2026/2027.
        $semesters = [
            [
                'academic_year_id' => $academicYear->id,
                'name' => 'Ganjil',
                'status' => 'active',
            ],
            [
                'academic_year_id' => $academicYear->id,
                'name' => 'Genap',
                'status' => 'inactive',
            ],
        ];

        foreach ($semesters as $semester) {
            // Membuat semester jika belum tersedia.
            Semester::firstOrCreate(
                [
                    'academic_year_id' => $semester['academic_year_id'],
                    'name' => $semester['name'],
                ],
                [
                    'status' => $semester['status'],
                ]
            );
        }
    }
}
