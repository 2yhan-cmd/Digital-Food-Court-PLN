<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
public function up()
{
    Schema::create('toko_settings', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('user_id');
        $table->string('nama_toko');
        $table->string('jam_operasi')->nullable();
        $table->text('deskripsi')->nullable();
        $table->string('logo')->nullable();
        $table->time('jam_buka')->nullable(); // TAMBAHKAN ->nullable()
        $table->time('jam_tutup')->nullable(); // TAMBAHKAN ->nullable()
        $table->timestamps();
        
        $table->foreign('user_id')->references('user_id')->on('users')->onDelete('cascade');
    });
}

    public function down(): void
    {
        Schema::dropIfExists('tokos');
    }
};
