<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AmalUsaha extends Model
{
    protected $table = 'amal_usaha';

    protected $fillable = [
        'nama',
        'kategori',
        'alamat',
        'pimpinan',
        'kontak',
        'deskripsi',
        'foto',
    ];

    public function scopeByKategori($query, string $kategori)
    {
        return $query->where('kategori', $kategori);
    }
}
