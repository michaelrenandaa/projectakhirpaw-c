<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pengajuan_sewas', function (Blueprint $table) {
            $table->id('id_pengajuan_sewa');

            $table->unsignedBigInteger('id_user');
            $table->unsignedBigInteger('id_kamar');

            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai_rencana');
            $table->unsignedSmallInteger('durasi_bulan');
            $table->decimal('harga_per_bulan', 12, 2);
            $table->decimal('estimasi_total', 12, 2);

            $table->boolean('syarat_disetujui')->default(false);
            $table->timestamp('syarat_disetujui_pada')->nullable();

            $table->text('catatan')->nullable();

            $table->enum('status_pengajuan', [
                'menunggu_persetujuan',
                'disetujui',
                'ditolak',
                'dibatalkan'
            ])->default('menunggu_persetujuan');

            $table->text('alasan_penolakan')->nullable();

            $table->unsignedBigInteger('diproses_oleh')->nullable();
            $table->timestamp('diproses_pada')->nullable();

            $table->foreign('id_user')
                ->references('id')
                ->on('users')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->foreign('id_kamar')
                ->references('id_kamar')
                ->on('kamars')
                ->restrictOnDelete()
                ->cascadeOnUpdate();
            
            $table->foreign('diproses_oleh')
                ->references('id')
                ->on('users')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->index(['status_pengajuan', 'tanggal_mulai']);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajuan_sewas');
    }
};
