<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    protected $table = 'activity_logs';

    protected $fillable = [
        'user_id',
        'aksi',
        'tabel',
        'record_id',
        'keterangan',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function log(string $aksi, string $tabel, ?int $recordId = null, ?string $keterangan = null): void
    {
        static::create([
            'user_id' => auth()->id(),
            'aksi' => $aksi,
            'tabel' => $tabel,
            'record_id' => $recordId,
            'keterangan' => $keterangan,
        ]);
    }
}
