<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transaksis', function (Blueprint $table) {
            // Jadikan nullable dan beri default 'Pusat'
            $table->string('kantor_cabang')->nullable()->default('Pusat')->after('kategori')->change();
        });
    }

    public function down(): void
    {
        Schema::table('transaksis', function (Blueprint $table) {
            $table->string('kantor_cabang')->nullable(false)->default(null)->change();
        });
    }
};
