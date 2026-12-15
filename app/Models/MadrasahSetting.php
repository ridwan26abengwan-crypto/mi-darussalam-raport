<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MadrasahSetting extends Model
{
    protected $fillable = [
        'kementerian',
        'nama_madrasah',
        'alamat',
        'kota_tanggal',
        'kelas',
        'semester',
        'tahun_pelajaran',
        'wali_kelas',
        'nominal_tagihan',
        'logo_path',
    ];
}
