<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('school_classes', function (Blueprint $table) {
            if (!Schema::hasColumn('school_classes', 'class_number')) {
                $table->string('class_number')->nullable();
            }

            if (!Schema::hasColumn('school_classes', 'status')) {
                $table->string('status', 30)->default('active');
            }
        });
    }

    public function down(): void
    {
        // kolomdi kelola oleh migrasi utama
    }

};