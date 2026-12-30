<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('study_groups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_class_id')->constrained('school_classes')->restrictOnDelete();
            $table->foreignId('semester_id')->constrained('semesters')->restrictOnDelete();
            $table->integer('capacity');
            $table->enum('status', ['active', 'inactive']);
            $table->timestamps();

            $table->unique('school_class_id', 'semester_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('study_groups');
    }
};