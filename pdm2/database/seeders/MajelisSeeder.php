<?php

namespace Database\Seeders;

use App\Models\Majelis;
use Illuminate\Database\Seeder;

class MajelisSeeder extends Seeder
{
    public function run(): void
    {
        $majelisLembaga = [
            ['Majelis Tarjih dan Tajdid', 'majelis', 'Kajian keagamaan, fatwa, dan pembinaan ibadah.'],
            ['Majelis Tabligh', 'majelis', 'Dakwah, kajian rutin, dan pembinaan mubaligh.'],
            ['Majelis Pendidikan Dasar, Menengah, dan Nonformal', 'majelis', 'Pembinaan sekolah dan madrasah Muhammadiyah.'],
            ['Majelis Pembinaan Kesehatan Umum', 'majelis', 'Klinik, layanan kesehatan, dan edukasi masyarakat.'],
            ['Majelis Pemberdayaan Masyarakat', 'majelis', 'Pendampingan petani, nelayan, dan komunitas.'],
            ['Majelis Ekonomi dan Kewirausahaan', 'majelis', 'Koperasi, UMKM, dan usaha jamaah.'],
            ['Majelis Wakaf dan Kehartabendaan', 'majelis', 'Tanah wakaf, sertifikasi, dan aset persyarikatan.'],
            ['Majelis Pustaka, Informasi, dan Digitalisasi', 'majelis', 'Media, publikasi, dan data organisasi.'],
            ['Majelis Pembinaan Kader dan SDI', 'majelis', 'Perkaderan dan pengembangan sumber daya insani.'],
            ['Lembaga Amil Zakat Infak dan Sedekah', 'lembaga', 'Penghimpunan dan penyaluran zakat, infak, sedekah.'],
            ['Lembaga Penanggulangan Bencana', 'lembaga', 'Tanggap darurat dan mitigasi bencana.'],
            ['Lembaga Pengembangan Cabang dan Ranting', 'lembaga', 'Penguatan struktur dan pembinaan AUM.'],
        ];

        foreach ($majelisLembaga as $index => $item) {
            Majelis::create([
                'nama' => $item[0],
                'jenis' => $item[1],
                'deskripsi' => $item[2],
                'ketua' => 'Nama Ketua',
                'urutan' => $index + 1,
            ]);
        }

        $ortom = [
            ['Aisyiyah', 'Gerakan perempuan Muhammadiyah di bidang dakwah, sosial, dan pendidikan.'],
            ['Pemuda Muhammadiyah', 'Kader pemuda dalam dakwah, kepemimpinan, dan kewirausahaan.'],
            ['Nasyiatul Aisyiyah', 'Kader putri muda: keluarga, anak, dan perempuan berkemajuan.'],
            ['Ikatan Pelajar Muhammadiyah', 'Wadah pelajar tingkat menengah.'],
            ['Ikatan Mahasiswa Muhammadiyah', 'Wadah mahasiswa dan intelektual muda.'],
            ['Hizbul Wathan', 'Kepanduan dan pembentukan karakter.'],
            ['Tapak Suci', 'Seni bela diri dan pembinaan akhlak.'],
        ];

        foreach ($ortom as $index => $item) {
            Majelis::create([
                'nama' => $item[0],
                'jenis' => 'ortom',
                'deskripsi' => $item[1],
                'ketua' => 'Nama Ketua',
                'urutan' => $index + 1,
            ]);
        }
    }
}
