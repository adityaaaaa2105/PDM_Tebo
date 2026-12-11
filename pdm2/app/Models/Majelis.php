<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Majelis extends Model
{
    protected $table = 'majelis';

    protected $fillable = [
        'nama',
        'jenis',
        'deskripsi',
        'ketua',
        'urutan',
    ];

    public function kegiatan()
    {
        return $this->hasMany(Kegiatan::class);
    }

    public function scopeByJenis($query, string $jenis)
    {
        return $query->where('jenis', $jenis);
    }

    public function scopeUrut($query)
    {
        return $query->orderBy('urutan');
    }
}
