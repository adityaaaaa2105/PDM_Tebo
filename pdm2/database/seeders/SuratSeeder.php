<?php

namespace Database\Seeders;

use App\Models\Surat;
use App\Models\User;
use Illuminate\Database\Seeder;

class SuratSeeder extends Seeder
{
    public function run(): void
    {
        $userId = User::first()->id;

        Surat::create([
            'jenis' => 'masuk',
            'nomor_surat' => '001/MSK/XI/2026',
            'tanggal' => '2026-11-02',
            'perihal' => 'Undangan rapat koordinasi',
            'asal_tujuan' => 'PWM Jambi',
            'ringkasan' => 'Undangan rapat koordinasi pimpinan daerah se-Provinsi Jambi.',
            'status' => 'Diproses',
            'user_id' => $userId,
        ]);

        Surat::create([
            'jenis' => 'keluar',
            'nomor_surat' => '002/KLR/XI/2026',
            'tanggal' => '2026-11-05',
            'perihal' => 'Pemberitahuan musyawarah cabang',
            'asal_tujuan' => 'Seluruh Cabang',
            'ringkasan' => 'Edaran persiapan pelaksanaan musyawarah cabang di Kabupaten Tebo.',
            'status' => 'Selesai',
            'user_id' => $userId,
        ]);
    }
}
