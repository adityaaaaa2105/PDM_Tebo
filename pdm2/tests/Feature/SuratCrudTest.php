<?php

namespace Tests\Feature;

use App\Models\Surat;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SuratCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_sekretaris_dapat_membuat_mengubah_dan_menghapus_surat(): void
    {
        $sekretaris = User::where('email', 'sekretaris@pdmtebo.or.id')->first();

        // Create
        $response = $this->actingAs($sekretaris)->post('/admin/surat', [
            'jenis' => 'keluar',
            'nomor_surat' => '099/KLR/XI/2026',
            'tanggal' => '2026-11-28',
            'perihal' => 'Undangan Uji Coba',
            'asal_tujuan' => 'Cabang Tebo Tengah',
            'status' => 'Diproses',
        ]);

        $response->assertRedirect('/admin/surat');
        $this->assertDatabaseHas('surat', ['nomor_surat' => '099/KLR/XI/2026']);

        $surat = Surat::where('nomor_surat', '099/KLR/XI/2026')->first();

        // Update
        $this->actingAs($sekretaris)->put("/admin/surat/{$surat->id}", [
            'jenis' => 'keluar',
            'nomor_surat' => '099/KLR/XI/2026',
            'tanggal' => '2026-11-28',
            'perihal' => 'Undangan Uji Coba Revisi',
            'asal_tujuan' => 'Cabang Tebo Tengah',
            'status' => 'Selesai',
        ])->assertRedirect('/admin/surat');

        $this->assertDatabaseHas('surat', ['perihal' => 'Undangan Uji Coba Revisi', 'status' => 'Selesai']);

        // Delete (soft delete)
        $this->actingAs($sekretaris)->delete("/admin/surat/{$surat->id}")
            ->assertRedirect('/admin/surat');

        $this->assertSoftDeleted('surat', ['id' => $surat->id]);
    }
}
