<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tagihan', function (Blueprint $table) {
            $table->string('id_tagihan', 20)->primary();
            $table->integer('id_sewa');
            $table->string('bulan_tagihan', 20);
            $table->date('jatuh_tempo');
            $table->decimal('nominal', 10, 2);
            $table->enum('status', ['Belum Lunas', 'Sedang Diproses', 'Lunas', 'Dibatalkan'])->default('Belum Lunas');
            $table->string('bukti_bayar', 255)->nullable();

            $table->foreign('id_sewa')
                ->references('id_sewa')
                ->on('penyewaan');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tagihan');
    }
};
