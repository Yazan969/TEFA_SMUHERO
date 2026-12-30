<?php

namespace Database\Seeders;

use App\Enums\Academic\StatusEnum;
use App\Models\Academic\Schedule;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ScheduleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schedule::create([
            'subject_teacher_id' => 1,
            'day' => 'Senin',
            'start_time' => '07:30:00',
            'end_time' => '09:00:00',
            'room' => 'Lab RPL 1',
            'status' => StatusEnum::Active,
        ]);

        Schedule::create([
            'subject_teacher_id' => 1,
            'day' => 'Selasa',
            'start_time' => '09:15:00',
            'end_time' => '10:45:00',
            'room' => 'R. Teori 2',
            'status' => StatusEnum::Active,
        ]);

        Schedule::create([
            'subject_teacher_id' => 2,
            'day' => 'Rabu',
            'start_time' => '13:00:00',
            'end_time' => '14:30:00',
            'room' => 'Lab TKJ 1',
            'status' => StatusEnum::Active,
        ]);
    }
}
