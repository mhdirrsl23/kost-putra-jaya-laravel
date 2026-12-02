<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penghuni', function (Blueprint $table) {
            $table->integer('id_penghuni', true);
            $table->integer('id_user')->nullable();
            $table->string('nama_lengkap', 100);
            $table->string('no_hp', 20);
            $table->string('asal_daerah', 100)->nullable();
            $table->string('foto_ktp', 255)->nullable();

            $table->foreign('id_user')
                ->references('id')
                ->on('users')
                ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penghuni');
    }
};
