<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up(): void
{
    Schema::table('toko_settings', function (Blueprint $table) {
        $table->string('foto_qris')->nullable();
    });
}

public function down(): void
{
    Schema::table('toko_settings', function (Blueprint $table) {
        $table->dropColumn('foto_qris');
    });
}
};
