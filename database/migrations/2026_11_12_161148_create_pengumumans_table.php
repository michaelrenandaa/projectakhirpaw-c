<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pengumumans', function (Blueprint $table) {
            $table->id('id_pengumuman');

            $table->unsignedBigInteger('dibuat_oleh');

            $table->string('judul', 150);
            $table->text('isi');
            $table->string('kategori', 50);
            $table->string('gambar')->nullable();

            $table->enum('status_pengumuman', [
                'draft',
                'dipublikasikan',
                'diarsipkan'
            ])->default('draft');

            $table->boolean('is_pinned')->default(false);

            $table->dateTime('tanggal_publish')->nullable();

            $table->foreign('dibuat_oleh')
                ->references('id')
                ->on('users')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->index([
                'status_pengumuman',
                'tanggal_publish'
            ]);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengumumans');
    }
};
