<?php

namespace Database\Seeders;

use App\Models\Academic\Position;
use App\Models\Academic\Teacher;
use App\Models\Academic\TeacherPosition;
use Illuminate\Database\Seeder;

class TeacherPositionSeeder extends Seeder
{
    public function run(): void
    {
        // Data penugasan jabatan guru.
        $assignments = [
            [
                'employee_number' => 'GURU001',
                'position_code' => 'GURU_MAPEL',
            ],
            [
                'employee_number' => 'GURU001',
                'position_code' => 'WALI_KELAS',
            ],
            [
                'employee_number' => 'GURU002',
                'position_code' => 'BK',
            ],
        ];

        foreach ($assignments as $assignment) {
            // Mencari guru berdasarkan nomor pegawai.
            $teacher = Teacher::where(
                'employee_number',
                $assignment['employee_number']
            )->first();

            // Mencari jabatan berdasarkan kode.
            $position = Position::where(
                'code',
                $assignment['position_code']
            )->first();

            // Lewati jika data guru atau jabatan belum tersedia.
            if (!$teacher || !$position) {
                continue;
            }

            // Membuat penugasan aktif jika belum tersedia.
            TeacherPosition::firstOrCreate(
                [
                    'teacher_id' => $teacher->id,
                    'position_id' => $position->id,
                    'status' => 'active',
                ],
                [
                    'assigned_at' => now()->toDateString(),
                    'ended_at' => null,
                ]
            );
        }
    }
}
