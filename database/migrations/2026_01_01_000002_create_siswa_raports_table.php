<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('siswa_raports', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('no_urut');
            $table->string('nama_siswa');
            $table->enum('status_pengumpulan', ['Sudah Dikumpulkan', 'Belum Dikumpulkan'])->default('Sudah Dikumpulkan');
            $table->date('tanggal_kumpul')->nullable();
            $table->unsignedBigInteger('jumlah_dibayar')->default(0);
            $table->string('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('siswa_raports');
    }
};
