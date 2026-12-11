<?php

namespace Database\Seeders;

use App\Models\Berita;
use App\Models\User;
use Illuminate\Database\Seeder;

class BeritaSeeder extends Seeder
{
    public function run(): void
    {
        $userId = User::first()->id;

        $data = [
            [
                'kategori' => 'Kajian',
                'published_at' => '2026-10-05 09:00:00',
                'judul' => 'Pengajian Ahad pagi bahas keluarga sakinah',
                'ringkasan' => 'Pimpinan Daerah mengundang seluruh cabang menghadiri kajian rutin bulanan.',
            ],
            [
                'kategori' => 'Pendidikan',
                'published_at' => '2026-09-28 10:00:00',
                'judul' => 'Musyawarah guru sekolah Muhammadiyah se-Tebo',
                'ringkasan' => 'Guru berbagi praktik mengajar dan merumuskan program mutu semester ini.',
            ],
            [
                'kategori' => 'Sosial',
                'published_at' => '2026-09-20 14:00:00',
                'judul' => 'Bantuan untuk warga terdampak banjir',
                'ringkasan' => 'LazisMu dan tim bencana menyalurkan logistik ke desa terdampak.',
            ],
            [
                'kategori' => 'Organisasi',
                'published_at' => '2026-09-12 08:30:00',
                'judul' => 'Rapat kerja daerah menyusun program tahunan',
                'ringkasan' => 'Majelis dan lembaga memaparkan rencana kerja dan anggaran.',
            ],
            [
                'kategori' => 'Kesehatan',
                'published_at' => '2026-09-02 08:00:00',
                'judul' => 'Cek kesehatan gratis di masjid cabang',
                'ringkasan' => 'Layanan tekanan darah, gula darah, dan konsultasi dokter.',
            ],
        ];

        foreach ($data as $item) {
            Berita::create([
                'judul' => $item['judul'],
                'slug' => Berita::createSlug($item['judul']),
                'kategori' => $item['kategori'],
                'ringkasan' => $item['ringkasan'],
                'isi' => $item['ringkasan'] . "\n\nKegiatan ini merupakan bagian dari program kerja Pimpinan Daerah Muhammadiyah Kabupaten Tebo untuk terus memberikan manfaat nyata bagi umat dan masyarakat luas di Bumi Sepucuk Adat Serumpun Pseko.",
                'status' => 'terbit',
                'published_at' => $item['published_at'],
                'user_id' => $userId,
            ]);
        }
    }
}
