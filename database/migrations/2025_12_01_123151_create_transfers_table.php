<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transfers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');  // user yang melakukan transfer
            $table->date('tanggal_transfer');       // tanggal transfer
            $table->integer('nominal_transfer');    // jumlah transfer
            $table->string('status')->default('menunggu');  // status: menunggu / disetujui / ditolak
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transfers');
    }
};
