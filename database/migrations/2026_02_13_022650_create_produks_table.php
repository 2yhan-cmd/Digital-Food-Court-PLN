<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produks', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('toko_id');
            $table->unsignedBigInteger('kategori_id')->nullable();
            $table->string('nama');
            $table->string('slug')->unique()->nullable();
            $table->text('deskripsi')->nullable();
            $table->integer('harga');
            $table->integer('stok')->default(0);
            $table->boolean('status')->default(1);
            $table->string('gambar')->nullable();
            $table->timestamps();

            $table->foreign('toko_id')
                  ->references('id')
                  ->on('toko_settings')
                  ->onDelete('cascade');

            $table->foreign('kategori_id')
                  ->references('kategori_id')
                  ->on('kategori_produks')
                  ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produks');
    }
};