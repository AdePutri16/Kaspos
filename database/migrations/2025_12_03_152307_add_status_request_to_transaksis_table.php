<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transaksis', function (Blueprint $table) {
            $table->string('status_pengajuan')->nullable()->after('request'); // status SPV
            $table->timestamp('request_date')->nullable()->after('status_pengajuan'); // tanggal request
        });
    }

    public function down(): void
    {
        Schema::table('transaksis', function (Blueprint $table) {
            $table->dropColumn(['status_pengajuan', 'request_date']);
        });
    }
};
