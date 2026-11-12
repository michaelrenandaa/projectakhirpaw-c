<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pembayarans', function (Blueprint $table) {
            $table->id('id_pembayaran');

            $table->unsignedBigInteger('id_tagihan');

            $table->string('kode_pembayaran', 30)->unique();
            $table->decimal('jumlah_bayar', 12, 2);

            $table->enum('metode_pembayaran', [
                'transfer_bank',
                'tunai'
            ]);

            $table->string('bukti_pembayaran')->nullable();

            $table->enum('status_pembayaran', [
                'menunggu_verifikasi',
                'berhasil',
                'ditolak'
            ])->default('menunggu_verifikasi');

            $table->text('alasan_penolakan')->nullable();
            $table->text('catatan')->nullable();

            $table->dateTime('dibayar_pada')->nullable();

            $table->unsignedBigInteger('diverifikasi_oleh')->nullable();
            $table->dateTime('diverifikasi_pada')->nullable();

            $table->foreign('id_tagihan')
                ->references('id_tagihan')
                ->on('tagihans')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->foreign('diverifikasi_oleh')
                ->references('id')
                ->on('users')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->index([
                'status_pembayaran',
                'dibayar_pada'
            ]);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayarans');
    }
};
