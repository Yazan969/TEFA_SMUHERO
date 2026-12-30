<?php

namespace Database\Seeders;

use App\Enums\Academic\StatusEnum;
use App\Models\Academic\Major;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MajorSeeder extends Seeder
{
    public function run(): void
    {
        Major::insert([
            [
                'major_name' => 'Rekayasa Perangkat Lunak',
                'status' => StatusEnum::Active
            ],
            [
                'major_name' => 'Teknik Komputer dan Jaringan',
                'status' => StatusEnum::Active
            ],
            [
                'major_name' => 'Teknik Pengelasan dan Fabrikasi Logam',
                'status' => StatusEnum::Active
            ],
            [
                'major_name' => 'Teknik Kendaraan Ringan ',
                'status' => StatusEnum::Active
            ],
            [
                'major_name' => 'Teknik dan Bisnis Sepeda Motor',
                'status' => StatusEnum::Active
            ],
        ]);
    }
}
