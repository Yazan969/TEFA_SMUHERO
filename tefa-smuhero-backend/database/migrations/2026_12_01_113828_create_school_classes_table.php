<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Membuat tabel school_classes.
    public function up(): void
    {
        Schema::create('school_classes', function (Blueprint $table) {

            // Membuat Primary Key dengan nama id.
            $table->id();

            // Menyimpan tingkat kelas, yaitu 10, 11, atau 12.
            $table->unsignedTinyInteger('grade_level');

            // Menyimpan nama jurusan, misalnya RPL atau TKJ.
            $table->string('major', 100);

            // Membuat kolom created_at dan updated_at.
            $table->timestamps();
        });
    }

    // Menghapus tabel school_classes jika migration dibatalkan.
    public function down(): void
    {
        Schema::dropIfExists('school_classes');
    }
};