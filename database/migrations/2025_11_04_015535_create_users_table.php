<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();

            // Data utama user
            $table->string('nama_lengkap');
            $table->enum('hak_akses', ['KCP', 'SPV']);
           $table->string('kantor_cabang')->nullable(); // <--- penting
            $table->string('nippos')->unique();
            $table->string('password');

            // Laravel default timestamps
            $table->timestamps();
        });
    }

    /**
     * Rollback migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
