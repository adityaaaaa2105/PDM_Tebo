<?php

namespace Database\Seeders;

use App\Models\Pengaturan;
use Illuminate\Database\Seeder;

class PengaturanSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'profil' => 'Muhammadiyah adalah gerakan Islam, dakwah amar makruf nahi munkar, dan tajdid yang berdiri sejak 1912. Di Tebo, Pimpinan Daerah mengoordinasikan Pimpinan Cabang, Ranting, majelis, lembaga, dan amal usaha di seluruh kabupaten.',
            'visi' => 'Terwujudnya masyarakat Islam yang sebenar-benarnya di Kabupaten Tebo, yang berkemajuan, mandiri, dan mencerahkan.',
            'misi' => "Memperkuat dakwah dan tajdid yang moderat dan berkemajuan.\nMeningkatkan mutu pendidikan, kesehatan, dan layanan sosial.\nMemberdayakan ekonomi jamaah dan masyarakat.\nMenguatkan organisasi dari daerah hingga ranting.\nMengembangkan kader dan literasi digital.",
            'alamat' => 'Jl. Lintas Tebo - Bungo Km. 3, Muara Tebo, Kabupaten Tebo, Jambi',
            'telepon' => '(0744) 21000',
            'email' => 'sekretariat@pdmtebo.or.id',
            'whatsapp' => '6280000000000',
            'periode' => '2022 - 2027',
        ];

        foreach ($data as $key => $value) {
            Pengaturan::setValue($key, $value);
        }
    }
}
