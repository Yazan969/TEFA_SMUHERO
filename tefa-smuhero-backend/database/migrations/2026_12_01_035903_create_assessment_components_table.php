<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        //perlu konfirmasi dari PM
        Schema::create('assessment_components', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subject_teacher_id')->constrained('subject_teachers')->restrictOnDelete();
            $table->string('name', 100);
            $table->decimal('weight', 5, 2);
            $table->text('description');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assessment_components');
    }
};