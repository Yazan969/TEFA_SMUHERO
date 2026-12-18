<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    //perlu konfirmasi isi kolom
    public function up(): void
    {
        Schema::create('semesters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('academic_year_id')->constrained('academic_years')->restrictOnDelete();
            $table->string('name', 50);
            $table->string('status', 30)->default('active');
            $table->timestamps();

        $table->unique(['academic_year_id', 'name']);
        });

    }

    public function down(): void
    {
        Schema::dropIfExists('semesters');
    }
};