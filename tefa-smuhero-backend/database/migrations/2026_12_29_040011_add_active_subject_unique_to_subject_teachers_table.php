<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('subject_teachers', function (Blueprint $table) {
            // Menghasilkan subject_id hanya ketika status pengampu aktif.
            // Pengampu inactive akan memiliki nilai NULL.
            $table->unsignedBigInteger('active_subject_id')
                ->nullable()
                ->storedAs("CASE WHEN status = 'active' THEN subject_id ELSE NULL END");

            // Mencegah dua pengampu aktif pada rombel dan mata pelajaran yang sama.
            // Baris inactive tetap dapat memiliki riwayat lebih dari satu.
            $table->unique(
                ['study_group_id', 'active_subject_id'],
                'subject_teachers_active_group_subject_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::table('subject_teachers', function (Blueprint $table) {
            // Menghapus pembatas ketika migration di-rollback.
            $table->dropUnique('subject_teachers_active_group_subject_unique');
            $table->dropColumn('active_subject_id');
        });
    }
};
