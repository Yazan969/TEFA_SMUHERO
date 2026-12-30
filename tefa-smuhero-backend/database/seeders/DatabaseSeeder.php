<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Membuat role admin dan guru.
        $this->call(RoleSeeder::class);

        // Membuat akun administrator.
        $this->call(AdminSeeder::class);

        // Membuat data master jabatan.
        $this->call(PositionSeeder::class);

        // Membuat akun dan profil guru.
        $this->call(TeacherSeeder::class);

        // Membuat riwayat penugasan jabatan guru.
        $this->call(TeacherPositionSeeder::class);

        // Membuat data siswa.
        $this->call(StudentSeeder::class);

        // Membuat data mata pelajaran.
        $this->call(SubjectSeeder::class);

        // Membuat data tahun ajaran.
        $this->call(AcademicYearSeeder::class);

        // Membuat semester berdasarkan tahun ajaran.
        $this->call(SemesterSeeder::class);

        // Mmebuat jurusan
        $this->call(MajorSeeder::class);
        
        // Mmebuat kelas
        $this->call(ClassSeeder::class);
        
        // Mmebuat kelas
        $this->call(StudyGroupSeeder::class);

        // Membuat pengempu mapel
        $this->call(SubjectTeacherSeeder::class);

        // Membuat jadwal
        $this->call(ScheduleSeeder::class);

        // Membuat jurnal guru
        $this->call(TeacherJournalSeeder::class);
    }
}
