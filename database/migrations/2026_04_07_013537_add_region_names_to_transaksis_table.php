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
    Schema::table('transaksis', function (Blueprint $table) {
        $table->string('province_name')->nullable()->after('province_id');
        $table->string('city_name')->nullable()->after('city_id');
        $table->string('district_name')->nullable()->after('district_id');
        $table->string('village_name')->nullable()->after('village_id');
    });
}

public function down(): void
{
    Schema::table('transaksis', function (Blueprint $table) {
        $table->dropColumn(['province_name', 'city_name', 'district_name', 'village_name']);
    });
}
};
