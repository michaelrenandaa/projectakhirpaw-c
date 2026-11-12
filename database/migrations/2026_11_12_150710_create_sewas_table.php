<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('sewas', function (Blueprint $table) {
            $table->id('id_sewa');

            // Relasi dengan pengajuan sewa
            $table->unsignedBigInteger('id_pengajuan_sewa')->unique();

            // Informasi penyewaan
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->unsignedSmallInteger('durasi_bulan');
            $table->decimal('harga_per_bulan', 12, 2);

            // Status penyewaan
            $table->enum('status_sewa', [
                'menunggu_pembayaran',
                'menunggu_mulai',
                'aktif',
                'berakhir',
                'dibatalkan'
            ])->default('menunggu_pembayaran');

            $table->text('catatan')->nullable();

            // Foreign Key
            $table->foreign('id_pengajuan_sewa')
                ->references('id_pengajuan_sewa')
                ->on('pengajuan_sewas')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sewas');
    }
};
