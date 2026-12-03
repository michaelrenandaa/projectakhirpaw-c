<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kamars', function (Blueprint $table) {
            $table->id('id_kamar');

            $table->string('nomor_kamar', 20)->unique();
            $table->decimal('harga_per_bulan', 12, 2);
            $table->decimal('luas_kamar', 8, 2)->nullable();
            $table->text('deskripsi')->nullable();
            $table->string('foto_kamar')->nullable();

            $table->enum('status_kamar', [
                'tersedia',
                'terisi',
                'perbaikan'
            ])->default('tersedia');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kamars');
    }
};
