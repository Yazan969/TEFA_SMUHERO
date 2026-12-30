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
                'name' => 'Rekayasa Perangkat Lunak',
                'status' => StatusEnum::Active
            ],
            [
                'name' => 'Teknik Komputer dan Jaringan',
                'status' => StatusEnum::Active
            ],
            [
                'name' => 'Teknik Pengelasan dan Fabrikasi Logam',
                'status' => StatusEnum::Active
            ],
            [
                'name' => 'Teknik Kendaraan Ringan ',
                'status' => StatusEnum::Active
            ],
            [
                'name' => 'Teknik dan Bisnis Sepeda Motor',
                'status' => StatusEnum::Active
            ],
        ]);
    }
}
