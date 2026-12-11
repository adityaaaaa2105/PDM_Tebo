<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Anggota extends Model
{
    use SoftDeletes;

    protected $table = 'anggota';

    protected $fillable = [
        'ranting_id',
        'nbm',
        'nama',
        'jenis_kelamin',
        'tanggal_lahir',
        'telepon',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
        ];
    }

    public function ranting()
    {
        return $this->belongsTo(Ranting::class);
    }

    public function scopeAktif($query)
    {
        return $query->where('status', 'aktif');
    }
}
