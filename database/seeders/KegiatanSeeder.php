<?php

namespace Database\Seeders;

use App\Models\Kegiatan;
use App\Models\Majelis;
use App\Models\User;
use Illuminate\Database\Seeder;

class KegiatanSeeder extends Seeder
{
    public function run(): void
    {
        $userId = User::first()->id;
        $tabligh = Majelis::where('nama', 'Majelis Tabligh')->first();
        $kader = Majelis::where('nama', 'Majelis Pembinaan Kader dan SDI')->first();

        $data = [
            [
                'judul' => 'Pengajian Ahad Pagi',
                'tanggal_mulai' => '2026-11-15',
                'lokasi' => 'Masjid Agung Tebo',
                'majelis_id' => $tabligh?->id,
                'status' => 'Rencana',
            ],
            [
                'judul' => 'Milad Muhammadiyah ke-114',
                'tanggal_mulai' => '2026-11-18',
                'lokasi' => 'Aula Utama PDM Tebo',
                'majelis_id' => null,
                'status' => 'Rencana',
            ],
            [
                'judul' => 'Musyawarah Cabang',
                'tanggal_mulai' => '2026-11-29',
                'lokasi' => 'Kecamatan Rimbo Bujang',
                'majelis_id' => null,
                'status' => 'Rencana',
            ],
            [
                'judul' => 'Baitul Arqam kader',
                'tanggal_mulai' => '2026-12-06',
                'lokasi' => 'Komplek Perguruan Muhammadiyah Tebo',
                'majelis_id' => $kader?->id,
                'status' => 'Rencana',
            ],
        ];

        foreach ($data as $item) {
            Kegiatan::create($item + [
                'deskripsi' => 'Agenda resmi Pimpinan Daerah Muhammadiyah Kabupaten Tebo.',
                'user_id' => $userId,
            ]);
        }
    }
}
