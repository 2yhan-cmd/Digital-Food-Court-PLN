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
Schema::create('users', function (Blueprint $table) {
    $table->id('user_id');

    // Login
    $table->string('username')->unique();
    $table->string('email')->unique();
    $table->string('password');
    $table->enum('role', ['admin', 'pedagang', 'user'])->default('user');

    // Data pribadi
    $table->string('nama_lengkap');
    $table->string('no_telp');
    $table->string('foto_profil')->nullable(); // 👈 FOTO PROFIL

    // Alamat (Indoregion)
    $table->char('province_id', 2)->nullable();
    $table->char('regency_id', 4)->nullable();
    $table->char('district_id', 7)->nullable();
    $table->char('village_id', 10)->nullable();

    // Alamat detail
    $table->text('alamat_lengkap')->nullable();

    $table->timestamps();
    $table->rememberToken();

});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
