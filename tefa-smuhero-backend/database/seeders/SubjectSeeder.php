<?php

namespace Database\Seeders;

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
                'status' => 'active',
            ],
            [
                'code' => 'BIN',
                'name' => 'Bahasa Indonesia',
                'category' => 'Umum',
                'status' => 'active',
            ],
            [
                'code' => 'BING',
                'name' => 'Bahasa Inggris',
                'category' => 'Umum',
                'status' => 'active',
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
