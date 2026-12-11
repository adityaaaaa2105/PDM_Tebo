<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Kegiatan extends Model
{
    use SoftDeletes;

    protected $table = 'kegiatan';

    protected $fillable = [
        'judul',
        'deskripsi',
        'tanggal_mulai',
        'tanggal_selesai',
        'lokasi',
        'majelis_id',
        'status',
        'user_id',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
        ];
    }

    public function majelis()
    {
        return $this->belongsTo(Majelis::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function lampiran()
    {
        return $this->hasMany(KegiatanLampiran::class);
    }

    public function scopeMendatang($query)
    {
        return $query->where('tanggal_mulai', '>=', now()->toDateString())
                     ->where('status', '!=', 'Selesai')
                     ->orderBy('tanggal_mulai');
    }

    public function getPenyelenggaraAttribute(): string
    {
        return $this->majelis?->nama ?? 'Pimpinan Daerah';
    }
}
