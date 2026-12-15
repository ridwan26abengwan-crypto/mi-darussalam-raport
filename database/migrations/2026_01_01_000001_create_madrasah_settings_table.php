<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('madrasah_settings', function (Blueprint $table) {
            $table->id();
            $table->string('kementerian')->default('KEMENTERIAN AGAMA REPUBLIK INDONESIA');
            $table->string('nama_madrasah')->default('MADRASAH IBTIDAIYAH SWASTA (MIS) DARUSSALAM');
            $table->string('alamat')->default('Kec. Cilamaya Wetan, Kab. Karawang, Jawa Barat');
            $table->string('kota_tanggal')->default('Ciasem, 16 Desember 2026');
            $table->string('kelas')->default('Kelas 3');
            $table->string('semester')->default('Ganjil');
            $table->string('tahun_pelajaran')->default('2026 / 2027');
            $table->string('wali_kelas')->default('Ridwan');
            $table->unsignedBigInteger('nominal_tagihan')->default(75000);
            $table->string('logo_path')->default('images/logo_kemenag.png');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('madrasah_settings');
    }
};
