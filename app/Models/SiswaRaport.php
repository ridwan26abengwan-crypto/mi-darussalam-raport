<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiswaRaport extends Model
{
    protected $fillable = [
        'no_urut',
        'nama_siswa',
        'status_pengumpulan',
        'tanggal_kumpul',
        'jumlah_dibayar',
        'keterangan',
    ];

    protected $casts = [
        'tanggal_kumpul' => 'date',
    ];

    public function getTagihanAttribute(): int
    {
        return MadrasahSetting::first()?->nominal_tagihan ?? 75000;
    }

    public function getKurangAttribute(): int
    {
        return max(0, $this->tagihan - $this->jumlah_dibayar);
    }

    public function getLebihAttribute(): int
    {
        return max(0, $this->jumlah_dibayar - $this->tagihan);
    }

    public function getStatusPembayaranAttribute(): string
    {
        if ($this->jumlah_dibayar > $this->tagihan) {
            return 'Lebih';
        }
        if ($this->jumlah_dibayar === $this->tagihan) {
            return 'Lunas';
        }
        return 'Kurang';
    }

    public function getNomorNotaAttribute(): string
    {
        return 'NTR/26-27/KLS3/' . str_pad((string) $this->no_urut, 3, '0', STR_PAD_LEFT);
    }
}
