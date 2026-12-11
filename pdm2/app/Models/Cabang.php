<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cabang extends Model
{
    protected $table = 'cabang';

    protected $fillable = [
        'nama',
        'kecamatan',
        'ketua',
        'alamat',
        'telepon',
    ];

    public function ranting()
    {
        return $this->hasMany(Ranting::class);
    }

    public function getJumlahRantingAttribute(): int
    {
        return $this->ranting()->count();
    }

    public function getJumlahAnggotaAttribute(): int
    {
        return Anggota::whereHas('ranting', fn($q) => $q->where('cabang_id', $this->id))->count();
    }
}
