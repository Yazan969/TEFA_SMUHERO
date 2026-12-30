<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('status', [
                'pending',
                'active',
                'inactive',
                'rejected',
            ])->default('pending')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // pastikan tdk ada status yg hilang saat rollback
        $hasNewStatus = DB::table('users')
            ->whereIn('status', ['pending', 'rejected'])
            ->exists();

        if ($hasNewStatus) {
            throw new RuntimeException(
                'Rollback dibatalkan: masih terdapat akun dengan status pending atau rejected.'
            );
        }

        Schema::table('users', function (Blueprint $table) {
            $table->enum('status', [
                'active',
                'inactive',
            ])->default('active')->change();
        });
    }
};
