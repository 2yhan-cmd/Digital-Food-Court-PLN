<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up()
{
    Schema::create('produk_kategori', function (Blueprint $table) {
        $table->id();

        $table->unsignedBigInteger('produk_id');
        $table->unsignedBigInteger('kategori_id');

        $table->timestamps();

        $table->foreign('produk_id')
              ->references('id')
              ->on('produks')
              ->onDelete('cascade');

        $table->foreign('kategori_id')
              ->references('kategori_id')
              ->on('kategori_produks')
              ->onDelete('cascade');
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produk_kategori');
    }
};
