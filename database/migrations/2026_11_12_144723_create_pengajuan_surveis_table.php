<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pengajuan_surveis', function (Blueprint $table) {
            $table->id('id_survei');

            $table->unsignedBigInteger('id_user');
            $table->unsignedBigInteger('id_kamar');

            $table->date('tanggal_survei');
            $table->time('waktu_survei');
            $table->text('catatan')->nullable();

            $table->enum('status_survei', [
                'menunggu_konfirmasi',
                'disetujui',
                'ditolak',
                'selesai',
                'dibatalkan'
            ])->default('menunggu_konfirmasi');

            $table->text('alasan_penolakan')->nullable();

            $table->unsignedBigInteger('diproses_oleh')->nullable();
            $table->timestamp('diproses_pada')->nullable();

            // Relasi ke tabel users sebagai pengaju
            $table->foreign('id_user')
                ->references('id')
                ->on('users')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            // Relasi ke tabel kamars
            $table->foreign('id_kamar')
                ->references('id_kamar')
                ->on('kamars')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            // Relasi ke users sebagai pemilik yang memproses
            $table->foreign('diproses_oleh')
                ->references('id')
                ->on('users')
                ->nullable()
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->index(['status_survei', 'tanggal_survei']);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajuan_surveis');
    }
};
