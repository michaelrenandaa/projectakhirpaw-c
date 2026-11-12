<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tagihans', function (Blueprint $table) {
            $table->id('id_tagihan');

            // Relasi dengan data penyewaan
            $table->unsignedBigInteger('id_sewa');

            // Informasi tagihan
            $table->string('kode_tagihan', 30)->unique();

            $table->enum('jenis_tagihan', [
                'pembayaran_awal',
                'sewa_bulanan',
                'lainnya'
            ]);

            // Periode tagihan
            $table->date('periode_mulai')->nullable();
            $table->date('periode_selesai')->nullable();

            // Tanggal tagihan
            $table->date('tanggal_terbit');
            $table->date('tanggal_jatuh_tempo');

            // Nominal dan keterangan
            $table->decimal('jumlah_tagihan', 12, 2);
            $table->text('keterangan')->nullable();

            // Status tagihan
            $table->enum('status_tagihan', [
                'belum_dibayar',
                'menunggu_verifikasi',
                'lunas',
                'terlambat',
                'dibatalkan'
            ])->default('belum_dibayar');

            // Foreign Key
            $table->foreign('id_sewa')
                ->references('id_sewa')
                ->on('sewas')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->index([
                'status_tagihan',
                'tanggal_jatuh_tempo'
            ]);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tagihans');
    }
};
