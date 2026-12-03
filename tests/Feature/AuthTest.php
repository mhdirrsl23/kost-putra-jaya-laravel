<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_landing_page_menampilkan_kamar_dari_database(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Kamar Melati')
            ->assertSee('Kamar Anggrek');
    }

    public function test_guest_diarahkan_ke_login_saat_membuka_dashboard(): void
    {
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/penghuni')->assertRedirect('/login');
    }

    public function test_admin_dapat_login_dan_membuka_dashboard(): void
    {
        $this->post('/login', [
            'username' => 'admin',
            'password' => 'admin123',
        ])->assertRedirect('/admin');

        $this->assertAuthenticatedAs(User::where('username', 'admin')->first());
        $this->get('/admin')->assertOk();
    }

    public function test_penghuni_tidak_dapat_membuka_dashboard_admin(): void
    {
        $penghuni = User::where('username', 'K003')->firstOrFail();

        $this->actingAs($penghuni)->get('/admin')->assertForbidden();
    }

    public function test_password_salah_tidak_membuat_session(): void
    {
        $this->from('/login')->post('/login', [
            'username' => 'admin',
            'password' => 'salah',
        ])->assertRedirect('/login');

        $this->assertGuest();
    }
}
