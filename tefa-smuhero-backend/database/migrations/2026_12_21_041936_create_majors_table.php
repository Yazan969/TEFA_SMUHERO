<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // lewati pembuatan jika table tersedia
        if(Schema::hasTable('majors')) {
            return;
        }

        Schema::create('majors',function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->string('status', 30);
            $table->timestamps();
        });
    }


    public function down(): void
    {
        // lindungi table yang berasal dari migrasi lokal yang sebelum nya
        $legacyMigrationExists = DB::table('migrations')
        ->where(
            'migration',
            '2026_12_21_041936_create_majors_table'
        )
        ->exists();

        if (!$legacyMigrationExists) {
            Schema::dropIfExists('majors');
        }
    }
};