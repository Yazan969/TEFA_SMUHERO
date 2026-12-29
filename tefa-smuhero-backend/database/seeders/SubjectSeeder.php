<?php

namespace Database\Seeders;

use App\Enums\Academic\StatusEnum;
use App\Models\Academic\Subject;
use Illuminate\Database\Seeder;

class SubjectSeeder extends Seeder
{
    public function run(): void
    {
        // Data mata pelajaran dummy.
        $subjects = [
            [
                'code' => 'MTK',
                'name' => 'Matematika',
                'category' => 'Umum',
                'status' => StatusEnum::Active,
            ],
            [
                'code' => 'BIN',
                'name' => 'Bahasa Indonesia',
                'category' => 'Umum',
                'status' => StatusEnum::Active,
            ],
            [
                'code' => 'BING',
                'name' => 'Bahasa Inggris',
                'category' => 'Umum',
                'status' => StatusEnum::Active,
            ],
        ];

        foreach ($subjects as $subject) {
            // Membuat mata pelajaran jika kode belum tersedia.
            Subject::firstOrCreate(
                ['code' => $subject['code']],
                $subject
            );
        }
    }
}
