<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HalamanPublikTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_semua_halaman_publik_dapat_diakses(): void
    {
        $routes = [
            '/',
            '/profil',
            '/pimpinan',
            '/majelis',
            '/amal-usaha',
            '/berita',
            '/agenda',
            '/kontak',
        ];

        foreach ($routes as $route) {
            $response = $this->get($route);
            $response->assertStatus(200);
        }
    }

    public function test_detail_berita_dapat_diakses(): void
    {
        $berita = \App\Models\Berita::terbit()->first();
        $this->assertNotNull($berita);

        $response = $this->get('/berita/' . $berita->slug);
        $response->assertStatus(200);
        $response->assertSee($berita->judul);
    }

    public function test_kirim_pesan_kontak_berhasil(): void
    {
        $response = $this->post('/kontak', [
            'nama' => 'Budi Santoso',
            'keperluan' => 'Surat dan undangan',
            'pesan' => 'Mohon informasi jadwal rapat koordinasi.',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('wa_url');
        $this->assertDatabaseHas('pesan_kontak', [
            'nama' => 'Budi Santoso',
            'keperluan' => 'Surat dan undangan',
        ]);
    }
}
