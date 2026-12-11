<?php

namespace Database\Seeders;

use App\Models\Pimpinan;
use Illuminate\Database\Seeder;

class PimpinanSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama' => 'Nama Ketua', 'jabatan' => 'Ketua', 'urutan' => 1],
            ['nama' => 'Nama Sekretaris', 'jabatan' => 'Sekretaris', 'urutan' => 2],
            ['nama' => 'Nama Bendahara', 'jabatan' => 'Bendahara', 'urutan' => 3],
            ['nama' => 'Nama Ketua Majelis', 'jabatan' => "Ketua Majelis Tarjih, Tajdid, Tabligh, Dan Da'wah", 'urutan' => 4],
            ['nama' => 'Nama Ketua Majelis', 'jabatan' => 'Ketua Majlis Didasmen Seni Budaya Dan olahraga', 'urutan' => 5],
            ['nama' => 'Nama Ketua Majelis', 'jabatan' => "Ketua Majlis Pendidikan Kader Dan Da'wah Khusus", 'urutan' => 6],
            ['nama' => 'Nama Ketua Majelis', 'jabatan' => 'Majelis Pustaka, Informasi, Hikmah, Dan Kebijakan Publik', 'urutan' => 7],
            ['nama' => 'Nama Ketua Majelis', 'jabatan' => 'Majelis Pembinaan Cabang Dan Ranting', 'urutan' => 8],
            ['nama' => 'Nama Ketua Majelis', 'jabatan' => 'Majelis Ekonomi Dan Kewirausahaan', 'urutan' => 9],
        ];

        foreach ($data as $row) {
            Pimpinan::create($row + ['periode' => '2022 - 2027', 'aktif' => true]);
        }
    }
}
