<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        //belum ada kolom status
        Schema::create('violations', function (Blueprint $table) {
            $table->id();
            $table->text('name');
            $table->integer('points');
            $table->string('category', 100);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('violations');
    }
};