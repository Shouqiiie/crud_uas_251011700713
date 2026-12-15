<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aplikasi_mobile', function (Blueprint $table) {
            $table->id('id_aplikasi');
            $table->string('gambar', 255);
            $table->string('nama_aplikasi', 150);
            $table->string('developer', 150);
            $table->string('versi', 50);
            $table->text('deskripsi');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aplikasi_mobile');
    }
};
