<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ranting extends Model
{
    protected $table = 'ranting';

    protected $fillable = [
        'cabang_id',
        'nama',
        'ketua',
    ];

    public function cabang()
    {
        return $this->belongsTo(Cabang::class);
    }

    public function anggota()
    {
        return $this->hasMany(Anggota::class);
    }

    public function getJumlahAnggotaAttribute(): int
    {
        return $this->anggota()->count();
    }
}
