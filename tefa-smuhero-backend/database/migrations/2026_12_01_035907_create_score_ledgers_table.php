<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        //belum ada kolom status
        Schema::create('score_ledgers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_score_id')->constrained('student_scores')->restrictOnDelete();
            $table->foreignId('learning_achievement_id')->constrained('learning_achievements')->restrictOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('score_ledgers');
    }
};