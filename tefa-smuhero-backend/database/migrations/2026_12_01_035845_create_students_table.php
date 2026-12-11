<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('student_number')->unique();
            $table->string('national_student_number')->unique();
            $table->string('name', 150);
            $table->string('gender', 20);
            $table->string('birth_place', 100);
            $table->date('birth_date');
            $table->text('address');
            $table->string('phone_number', 30);
            $table->string('parent_name', 150);
            $table->string('status', 30)->default('active');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};