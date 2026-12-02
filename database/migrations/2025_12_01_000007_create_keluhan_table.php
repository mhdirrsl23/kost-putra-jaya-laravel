<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('keluhan', function (Blueprint $table) {
            $table->integer('id_keluhan', true);
            $table->integer('id_sewa');
            $table->string('judul', 100);
            $table->text('deskripsi');
            $table->string('foto_bukti', 255)->nullable();
            $table->enum('status', ['Pending', 'Proses', 'Selesai'])->default('Pending');
            $table->timestamp('tanggal_lapor')->nullable()->useCurrent();

            $table->foreign('id_sewa')
                ->references('id_sewa')
                ->on('penyewaan');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('keluhan');
    }
};
