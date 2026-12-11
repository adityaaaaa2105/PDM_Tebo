<?php

namespace Database\Seeders;

use App\Models\AmalUsaha;
use Illuminate\Database\Seeder;

class AmalUsahaSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['SD/MI Muhammadiyah', 'pendidikan', 'Pendidikan dasar berkarakter Islami.'],
            ['SMP/MTs Muhammadiyah', 'pendidikan', 'Pendidikan menengah pertama.'],
            ['SMA/SMK/MA Muhammadiyah', 'pendidikan', 'Pendidikan menengah atas dan kejuruan.'],
            ['TK ABA', 'pendidikan', 'Pendidikan anak usia dini Aisyiyah.'],
            ['Klinik Muhammadiyah', 'kesehatan', 'Layanan kesehatan dasar.'],
            ['Posyandu dan layanan ibu anak', 'kesehatan', 'Pembinaan kesehatan keluarga.'],
            ['Panti asuhan', 'sosial', 'Pengasuhan dan pendidikan anak yatim.'],
            ['LazisMu Tebo', 'sosial', 'Zakat, infak, dan program bantuan.'],
            ['Koperasi dan BUMM', 'ekonomi', 'Usaha mikro jamaah.'],
        ];

        foreach ($data as $item) {
            AmalUsaha::create([
                'nama' => $item[0],
                'kategori' => $item[1],
                'deskripsi' => $item[2],
                'alamat' => 'Kabupaten Tebo, Jambi',
                'pimpinan' => 'Nama Pimpinan',
                'kontak' => '081200000000',
            ]);
        }
    }
}
