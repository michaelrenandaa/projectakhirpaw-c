<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fasilitas', function (Blueprint $table) {
            $table->id('id_fasilitas');

            $table->string('nama_fasilitas', 100)->unique();
            $table->string('kategori', 50);
            $table->text('deskripsi')->nullable();
            $table->string('ikon')->nullable();
            $table->string('foto_fasilitas')->nullable();

            $table->enum('status_fasilitas', [
                'aktif',
                'tidak_aktif'
            ])->default('aktif');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fasilitas');
    }
};
