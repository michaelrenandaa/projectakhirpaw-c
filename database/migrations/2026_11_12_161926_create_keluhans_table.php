<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('keluhans', function (Blueprint $table) {
            $table->id('id_keluhan');

            $table->unsignedBigInteger('id_user');

            $table->unsignedBigInteger('id_sewa')->nullable();

            $table->string('judul', 150);
            $table->string('kategori', 50);
            $table->text('deskripsi');
            $table->string('lampiran')->nullable();

            $table->enum('status_keluhan', [
                'menunggu',
                'diproses',
                'selesai'
            ])->default('menunggu');

            $table->text('tanggapan')->nullable();
            $table->unsignedBigInteger('ditanggapi_oleh')->nullable();
            $table->timestamp('ditanggapi_pada')->nullable();

            $table->foreign('id_user')
                ->references('id')
                ->on('users')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->foreign('id_sewa')
                ->references('id_sewa')
                ->on('sewas')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->foreign('ditanggapi_oleh')
                ->references('id')
                ->on('users')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->index(['status_keluhan', 'created_at']);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('keluhans');
    }
};
