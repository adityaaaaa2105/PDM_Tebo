<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_halaman_login_dapat_diakses(): void
    {
        $this->get('/login')->assertStatus(200);
    }

    public function test_registrasi_publik_dimatikan(): void
    {
        $this->get('/register')->assertStatus(404);
    }

    public function test_admin_dapat_login_dan_akses_dashboard(): void
    {
        $admin = User::where('email', 'admin@pdmtebo.or.id')->first();

        $response = $this->post('/login', [
            'email' => $admin->email,
            'password' => 'pdm2026',
        ]);

        $response->assertRedirect('/dashboard');
        $this->actingAs($admin)->get('/admin')->assertStatus(200);
    }

    public function test_operator_tidak_dapat_mengakses_modul_surat(): void
    {
        $operator = User::where('email', 'operator@pdmtebo.or.id')->first();

        $this->actingAs($operator)->get('/admin/surat')->assertStatus(403);
    }
}
