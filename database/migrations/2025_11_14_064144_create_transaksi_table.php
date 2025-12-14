<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksis', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal'); // Tanggal transaksi
            $table->string('kategori'); // Nama kategori
            $table->enum('jenis', ['Pemasukan','Pengeluaran']); // Jenis transaksi
            $table->string('keterangan')->nullable(); // Keterangan
            $table->integer('jumlah')->default(0); // Jumlah nominal input user
            $table->bigInteger('pemasukan')->default(0); // Nilai pemasukan
            $table->bigInteger('pengeluaran')->default(0); // Nilai pengeluaran
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksis');
    }
};
