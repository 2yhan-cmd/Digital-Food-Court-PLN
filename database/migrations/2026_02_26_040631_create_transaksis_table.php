<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksis', function (Blueprint $table) {
            $table->id();
            $table->string('order_id')->unique(); // ID unik untuk Midtrans
            $table->unsignedBigInteger('user_id');
            $table->integer('total_harga');

            // Alamat pengiriman
            $table->string('nama_penerima');
            $table->string('no_telp');
            $table->string('province_id')->nullable();
            $table->string('city_id')->nullable();
            $table->string('district_id')->nullable();
            $table->string('village_id')->nullable();
            $table->text('alamat_lengkap');

            // Status Midtrans
            $table->enum('status', [
                'pending',
                'success',
                'failed',
                'expired',
                'cancel'
            ])->default('pending');

            $table->string('snap_token')->nullable();
            $table->string('payment_type')->nullable();
            $table->timestamps();

            $table->foreign('user_id')
                  ->references('user_id')
                  ->on('users')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksis');
    }
};