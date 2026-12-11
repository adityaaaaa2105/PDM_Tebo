<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KegiatanLampiran extends Model
{
    protected $table = 'kegiatan_lampiran';

    protected $fillable = [
        'kegiatan_id',
        'nama_file',
        'path',
    ];

    public function kegiatan()
    {
        return $this->belongsTo(Kegiatan::class);
    }
}
