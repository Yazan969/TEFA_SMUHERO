<?php

namespace Database\Seeders;

use App\Enums\Academic\StatusEnum;
use App\Models\Academic\TeacherJournal;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TeacherJournalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        TeacherJournal::create([
            'schedule_id' => 1,
            'date' => '2026-12-28',
            'activity_title' => 'Pengenalan Laravel 13',
            'activity_detail' => 'Menjelaskan struktur folder, routing apiResource, dan konsep dependency injection.',
            'notes' => 'Semua siswa hadir lengkap',
            'status' => StatusEnum::Active,
        ]);

        TeacherJournal::create([
            'schedule_id' => 1,
            'date' => '2026-12-29',
            'activity_title' => 'Validasi FormRequest',
            'activity_detail' => 'Praktik memisahkan aturan validasi ke FormRequest dan menguji payload di Postman.',
            'notes' => null,
            'status' => StatusEnum::Active,
        ]);

        TeacherJournal::create([
            'schedule_id' => 2,
            'date' => '2026-12-30',
            'activity_title' => 'Review Tugas Akhir',
            'activity_detail' => 'Evaluasi skema relasi database dan pengecekan konsistensi Repository.',
            'notes' => '2 siswa izin sakit',
            'status' => StatusEnum::Inactive,
        ]);
    }
}
