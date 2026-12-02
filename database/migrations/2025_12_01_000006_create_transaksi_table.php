<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksi', function (Blueprint $table) {
            $table->integer('id_transaksi', true);
            $table->string('id_tagihan', 20)->nullable();
            $table->integer('id_sewa')->nullable();
            $table->date('tanggal_bayar');
            $table->string('keterangan', 255);
            $table->decimal('nominal', 10, 2);
            $table->enum('metode', ['Tunai', 'Transfer']);
            $table->enum('tipe', ['Pemasukan', 'Pengeluaran'])->default('Pemasukan');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi');
    }
};
