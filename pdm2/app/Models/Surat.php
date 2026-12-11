<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Surat extends Model
{
    use SoftDeletes;

    protected $table = 'surat';

    protected $fillable = [
        'jenis',
        'nomor_surat',
        'tanggal',
        'perihal',
        'asal_tujuan',
        'ringkasan',
        'file_path',
        'status',
        'disposisi',
        'user_id',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeMasuk($query)
    {
        return $query->where('jenis', 'masuk');
    }

    public function scopeKeluar($query)
    {
        return $query->where('jenis', 'keluar');
    }

    public static function generateNomor(string $jenis): string
    {
        $prefix = $jenis === 'masuk' ? 'MSK' : 'KLR';
        $bulan = now()->format('m');
        $romawi = ['', 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];
        $tahun = now()->year;
        $count = static::where('jenis', $jenis)->whereYear('tanggal', $tahun)->count() + 1;

        return sprintf('%03d/%s/%s/%d', $count, $prefix, $romawi[(int)$bulan], $tahun);
    }
}
