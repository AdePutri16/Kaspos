<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengosongan_kas', function (Blueprint $table) {

            $table->id();

            // Relasi user
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // Data nilai
            $table->decimal('kas_hari_ini', 15, 0)->nullable();
            $table->decimal('kas_setor', 15, 0)->nullable();
            $table->decimal('panjar_bpm', 15, 0)->nullable();
            $table->decimal('amprah_hari_ini', 15, 0)->nullable();
            $table->decimal('total_bpm', 15, 0)->nullable();
            $table->decimal('total_pecahan', 15, 0)->nullable();
            $table->decimal('selisih_kas', 15, 0)->nullable();
            $table->decimal('selisih_bpm', 15, 0)->nullable();
            $table->string('keterangan_selisih')->nullable();

            // Pecahan
            $table->decimal('pecahan_100000', 15, 0)->nullable();
            $table->decimal('pecahan_75000', 15, 0)->nullable();
            $table->decimal('pecahan_50000', 15, 0)->nullable();
            $table->decimal('pecahan_20000', 15, 0)->nullable();
            $table->decimal('pecahan_10000', 15, 0)->nullable();
            $table->decimal('pecahan_5000', 15, 0)->nullable();
            $table->decimal('pecahan_2000', 15, 0)->nullable();
            $table->decimal('pecahan_1000', 15, 0)->nullable();
            $table->decimal('pecahan_lainnya', 15, 0)->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengosongan_kas');
    }
};
