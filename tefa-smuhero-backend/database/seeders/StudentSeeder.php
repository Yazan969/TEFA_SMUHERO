<?php

namespace Database\Seeders;

use App\Enums\Academic\GenderEnum;
use App\Enums\Academic\StatusEnum;
use App\Models\Academic\Student;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        // Data siswa dummy untuk pengujian.
        $students = [
            [
                "student_number" => "001",
                "national_student_number" => "0001",
                "name" => "Raditya SH",
                "gender" => GenderEnum::Male,
                "birth_place" => "Rogojampi",
                "birth_date" => "2009-06-19",
                "address" => "Jl. Prejengan 1, Rogojampi",
                "phone_number" => "081234567805",
                "parent_name" => "Wahyu Kurniawan",
                "status" => StatusEnum::Active
            ],
            [
                "student_number" => "002",
                "national_student_number" => "0002",
                "name" => "Aji Putra P",
                "gender" => GenderEnum::Male,
                "birth_place" => "Rogojampi",
                "birth_date" => "2009-06-19",
                "address" => "Jl. Prejengan 1, Rogojampi",
                "phone_number" => "081234567805",
                "parent_name" => "Wahyu Kurniawan",
                "status" => StatusEnum::Active
            ],
            [
                "student_number" => "003",
                "national_student_number" => "0003",
                "name" => "Khevin",
                "gender" => GenderEnum::Male,
                "birth_place" => "Rogojampi",
                "birth_date" => "2009-06-19",
                "address" => "Jl. Prejengan 1, Rogojampi",
                "phone_number" => "081234567805",
                "parent_name" => "Wahyu Kurniawan",
                "status" => StatusEnum::Active
            ],
            [
                "student_number" => "004",
                "national_student_number" => "0004",
                "name" => "Sawit",
                "gender" => GenderEnum::Male,
                "birth_place" => "Rogojampi",
                "birth_date" => "2009-06-19",
                "address" => "Jl. Prejengan 1, Rogojampi",
                "phone_number" => "081234567805",
                "parent_name" => "Wahyu Kurniawan",
                "status" => StatusEnum::Active
            ],
            [
                "student_number" => "003",
                "national_student_number" => "0003",
                "name" => "Hama",
                "gender" => GenderEnum::Male,
                "birth_place" => "Rogojampi",
                "birth_date" => "2009-06-19",
                "address" => "Jl. Prejengan 1, Rogojampi",
                "phone_number" => "081234567805",
                "parent_name" => "Wahyu Kurniawan",
                "status" => StatusEnum::Active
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
