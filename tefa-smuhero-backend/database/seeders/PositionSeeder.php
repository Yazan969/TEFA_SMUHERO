<?php

namespace Database\Seeders;

use App\Models\Academic\Position;
use Illuminate\Database\Seeder;

class PositionSeeder extends Seeder
{
    public function run(): void
    {
        // Data master jabatan guru.
        $positions = [
            [
                'name' => 'Guru Mata Pelajaran',
                'code' => 'GURU_MAPEL',
                'description' => 'Guru pengampu mata pelajaran.',
            ],
            [
                'name' => 'Wali Kelas',
                'code' => 'WALI_KELAS',
                'description' => 'Guru yang bertanggung jawab sebagai wali kelas.',
            ],
            [
                'name' => 'Bimbingan Konseling',
                'code' => 'BK',
                'description' => 'Guru yang bertugas pada layanan bimbingan konseling.',
            ],
        ];

        // Membuat data jika belum tersedia berdasarkan kode jabatan.
        foreach ($positions as $position) {
            Position::firstOrCreate(
                ['code' => $position['code']],
                $position
            );
        }
    }
}
