<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengumuman', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('judul', 150);
            $table->text('isi');
            $table->string('penulis', 50)->default('Admin');
            $table->date('tanggal');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengumuman');
    }
};
