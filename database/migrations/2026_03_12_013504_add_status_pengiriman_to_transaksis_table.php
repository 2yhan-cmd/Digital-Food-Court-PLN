<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transaksis', function (Blueprint $table) {
            $table->enum('status_pengiriman', [
                'menunggu',       // default, belum diproses admin
                'dalam_pengiriman', // admin sudah kirim
                'diterima',       // pembeli konfirmasi terima
            ])->default('menunggu')->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('transaksis', function (Blueprint $table) {
            $table->dropColumn('status_pengiriman');
        });
    }
};