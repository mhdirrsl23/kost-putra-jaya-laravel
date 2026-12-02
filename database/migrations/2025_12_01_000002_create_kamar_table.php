<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kamar', function (Blueprint $table) {
            $table->string('id_kamar', 10)->primary();
            $table->string('nama_kamar', 100);
            $table->enum('tipe', ['AC', 'Non AC']);
            $table->enum('lantai', ['Lantai 1', 'Lantai 2', 'Lantai 3']);
            $table->decimal('harga', 10, 2);
            $table->enum('status', ['kosong', 'terisi'])->default('kosong');
            $table->string('foto_kamar', 255)->default('default_room.jpg');
            $table->text('deskripsi')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kamar');
    }
};
