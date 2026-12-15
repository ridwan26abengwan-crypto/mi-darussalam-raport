<?php

namespace Database\Seeders;

use App\Models\MadrasahSetting;
use App\Models\SiswaRaport;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        MadrasahSetting::firstOrCreate(['id' => 1], [
            'kementerian' => 'KEMENTERIAN AGAMA REPUBLIK INDONESIA',
            'nama_madrasah' => 'MADRASAH IBTIDAIYAH SWASTA (MIS) DARUSSALAM',
            'alamat' => 'Kec. Cilamaya Wetan, Kab. Karawang, Jawa Barat',
            'kota_tanggal' => 'Ciasem, 16 Desember 2026',
            'kelas' => 'Kelas 3',
            'semester' => 'Ganjil',
            'tahun_pelajaran' => '2026 / 2027',
            'wali_kelas' => 'Ridwan',
            'nominal_tagihan' => 75000,
            'logo_path' => 'images/logo_kemenag.png',
        ]);

        $students = [
            ['no_urut' => 1,  'nama_siswa' => 'ADIFA ADZKYA',                'jumlah_dibayar' => 0],
            ['no_urut' => 2,  'nama_siswa' => 'AHMAD SYAUQY ABQORY',         'jumlah_dibayar' => 75000],
            ['no_urut' => 3,  'nama_siswa' => 'AISYAH NURINDAH PUTRI',       'jumlah_dibayar' => 0],
            ['no_urut' => 4,  'nama_siswa' => 'ALMA WIDYA PUTRI',            'jumlah_dibayar' => 0],
            ['no_urut' => 5,  'nama_siswa' => 'ALMEERA AZZAHRA FATHUNISSA',  'jumlah_dibayar' => 75000],
            ['no_urut' => 6,  'nama_siswa' => 'ALYA TUNNISA NURHASANAH',     'jumlah_dibayar' => 0],
            ['no_urut' => 7,  'nama_siswa' => 'AQILA FARIZA',                'jumlah_dibayar' => 0],
            ['no_urut' => 8,  'nama_siswa' => 'CINTA LESTARI',               'jumlah_dibayar' => 0],
            ['no_urut' => 9,  'nama_siswa' => 'DEWI SAFITRI',                'jumlah_dibayar' => 0],
            ['no_urut' => 10, 'nama_siswa' => 'INTAN MUTIYATUN SUJANA',      'jumlah_dibayar' => 0],
            ['no_urut' => 11, 'nama_siswa' => 'MUHAMAD ILHAM',               'jumlah_dibayar' => 0],
            ['no_urut' => 12, 'nama_siswa' => 'MUHAMMAD WILDANSYAH',         'jumlah_dibayar' => 0],
            ['no_urut' => 13, 'nama_siswa' => 'SARMILAH NURAZIZAH',          'jumlah_dibayar' => 0],
            ['no_urut' => 14, 'nama_siswa' => 'TSABITA MAZIYA IBTIHAJ',      'jumlah_dibayar' => 0],
        ];

        foreach ($students as $s) {
            SiswaRaport::updateOrCreate(
                ['no_urut' => $s['no_urut']],
                [
                    'nama_siswa' => $s['nama_siswa'],
                    'status_pengumpulan' => 'Sudah Dikumpulkan',
                    'tanggal_kumpul' => null,
                    'jumlah_dibayar' => $s['jumlah_dibayar'],
                ]
            );
        }
    }
}
