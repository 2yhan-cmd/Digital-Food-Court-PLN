<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('toko_midtrans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('toko_id')
                  ->constrained('toko_settings')
                  ->onDelete('cascade');

            $table->string('server_key');
            $table->string('client_key');
            $table->boolean('is_production')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('toko_midtrans');
    }
};
