<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('toko_settings', function (Blueprint $table) {
            $table->text('alamat')->nullable()->after('jam_tutup');
            $table->string('maps_url')->nullable()->after('alamat');
        });
    }

    public function down(): void
    {
        Schema::table('toko_settings', function (Blueprint $table) {
            $table->dropColumn(['alamat', 'maps_url']);
        });
    }
};