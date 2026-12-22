<?php

namespace Database\Seeders;

use App\Models\Academic\Student;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        // Data siswa dummy untuk pengujian.
        $students = [
            [
                'student_number' => 'SISWA001',
                'national_student_number' => '0098765432',
                'name' => 'Andi Pratama',
                'gender' => 'male',
                'birth_place' => 'Banyuwangi',
                'birth_date' => '2008-03-15',
                'address' => 'Rogojampi, Banyuwangi',
                'phone_number' => '081234567803',
                'parent_name' => 'Bapak Ahmad',
                'status' => 'active',
            ],
            [
                'student_number' => 'SISWA002',
                'national_student_number' => '0098765433',
                'name' => 'Dewi Lestari',
                'gender' => 'female',
                'birth_place' => 'Banyuwangi',
                'birth_date' => '2008-07-20',
                'address' => 'Rogojampi, Banyuwangi',
                'phone_number' => '081234567804',
                'parent_name' => 'Ibu Siti',
                'status' => 'active',
            ],
        ];

        foreach ($students as $student) {
            // Membuat siswa jika nomor induk belum tersedia.
            Student::firstOrCreate(
                ['student_number' => $student['student_number']],
                $student
            );
        }
    }
}
