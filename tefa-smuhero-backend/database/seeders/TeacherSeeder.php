<?php

namespace Database\Seeders;

use App\Enums\Academic\GenderEnum;
use App\Enums\Academic\StatusEnum;
use App\Models\User;
use App\Models\Academic\Teacher;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

//seeder ini bisa menggunakan Enum, tapi belum diterapkan
class TeacherSeeder extends Seeder
{
    public function run(): void
    {
        // Data akun dan profil guru untuk pengujian.
        $teachers = [
            [
                'user' => [
                    'name' => 'Budi Santoso',
                    'email' => 'budi.guru@smuhero.test',
                    'password' => 'Guru12345',
                    'status' => StatusEnum::Active,
                ],
                'teacher' => [
                    'employee_number' => 'GURU001',
                    'name' => 'Budi Santoso',
                    'gender' => GenderEnum::Male,
                    'birth_place' => 'Banyuwangi',
                    'birth_date' => '1985-05-12',
                    'phone_number' => '081234567801',
                    'status' => StatusEnum::Active,
                ],
            ],
            [
                'user' => [
                    'name' => 'Siti Aminah',
                    'email' => 'siti.guru@smuhero.test',
                    'password' => 'Guru12345',
                    'status' => StatusEnum::Active,
                ],
                'teacher' => [
                    'employee_number' => 'GURU002',
                    'name' => 'Siti Aminah',
                    'gender' => GenderEnum::Female,
                    'birth_place' => 'Jember',
                    'birth_date' => '1990-08-20',
                    'phone_number' => '081234567802',
                    'status' => StatusEnum::Active,
                ],
            ],
        ];

        foreach ($teachers as $data) {
            DB::transaction(function () use ($data) {
                // Membuat akun User jika belum tersedia.
                $user = User::firstOrCreate(
                    ['email' => $data['user']['email']],
                    [
                        'name' => $data['user']['name'],
                        'password' => Hash::make($data['user']['password']),
                        'status' => $data['user']['status'],
                    ]
                );

                // Memastikan akun memiliki role guru.
                $user->assignRole('teacher');

                // Membuat profil guru jika belum tersedia.
                Teacher::firstOrCreate(
                    ['employee_number' => $data['teacher']['employee_number']],
                    array_merge(
                        $data['teacher'],
                        ['user_id' => $user->id]
                    )
                );
            });
        }
    }
}
