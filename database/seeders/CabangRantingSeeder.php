<?php

namespace Database\Seeders;

use App\Models\Cabang;
use App\Models\Ranting;
use App\Models\Anggota;
use Illuminate\Database\Seeder;

class CabangRantingSeeder extends Seeder
{
    public function run(): void
    {
        $cabangData = [
            ['nama' => 'Cabang Contoh A', 'kecamatan' => 'Tebo Tengah', 'ketua' => 'Nama Ketua', 'ranting_count' => 5, 'anggota_per_ranting' => 4],
            ['nama' => 'Cabang Contoh B', 'kecamatan' => 'Rimbo Bujang', 'ketua' => 'Nama Ketua', 'ranting_count' => 4, 'anggota_per_ranting' => 4],
            ['nama' => 'Cabang Contoh C', 'kecamatan' => 'Tebo Ilir', 'ketua' => 'Nama Ketua', 'ranting_count' => 3, 'anggota_per_ranting' => 3],
        ];

        $nbmCounter = 1001;
        foreach ($cabangData as $c) {
            $cabang = Cabang::create([
                'nama' => $c['nama'],
                'kecamatan' => $c['kecamatan'],
                'ketua' => $c['ketua'],
                'alamat' => 'Kecamatan ' . $c['kecamatan'] . ', Kabupaten Tebo',
                'telepon' => '081200000000',
            ]);

            for ($i = 1; $i <= $c['ranting_count']; $i++) {
                $ranting = Ranting::create([
                    'cabang_id' => $cabang->id,
                    'nama' => "Ranting {$c['kecamatan']} {$i}",
                    'ketua' => "Ketua Ranting {$i}",
                ]);

                for ($j = 1; $j <= $c['anggota_per_ranting']; $j++) {
                    Anggota::create([
                        'ranting_id' => $ranting->id,
                        'nbm' => (string) $nbmCounter++,
                        'nama' => "Anggota Contoh {$cabang->id}-{$i}-{$j}",
                        'jenis_kelamin' => $j % 2 === 0 ? 'P' : 'L',
                        'status' => 'aktif',
                    ]);
                }
            }
        }
    }
}
