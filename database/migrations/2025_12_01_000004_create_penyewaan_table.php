<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penyewaan', function (Blueprint $table) {
            $table->integer('id_sewa', true);
            $table->integer('id_penghuni');
            $table->string('id_kamar', 10);
            $table->date('tanggal_masuk');
            $table->enum('status_sewa', ['Pending', 'Aktif', 'Selesai', 'Dibatalkan', 'Sanksi'])->default('Pending');
            $table->string('bukti_booking', 255)->nullable();
            $table->enum('metode_bayar_awal', ['Tunai', 'Transfer'])->nullable();

            $table->foreign('id_penghuni')
                ->references('id_penghuni')
                ->on('penghuni');
            $table->foreign('id_kamar')
                ->references('id_kamar')
                ->on('kamar');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penyewaan');
    }
};
