<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pimpinan extends Model
{
    protected $table = 'pimpinan';

    protected $fillable = [
        'nama',
        'jabatan',
        'periode',
        'foto',
        'urutan',
        'aktif',
    ];

    protected function casts(): array
    {
        return [
            'aktif' => 'boolean',
        ];
    }

    public function scopeAktif($query)
    {
        return $query->where('aktif', true);
    }

    public function scopeUrut($query)
    {
        return $query->orderBy('urutan');
    }

    public function getInitialAttribute(): string
    {
        $clean = preg_replace('/[^A-Za-z]/', '', $this->nama);
        return strtoupper(substr($clean, 0, 1) ?: 'P');
    }
}
