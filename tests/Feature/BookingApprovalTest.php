<?php

namespace Tests\Feature;

use App\Models\Kamar;
use App\Models\Penghuni;
use App\Models\Penyewaan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingApprovalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_booking_kedua_tidak_bisa_disetujui_jika_kamar_sudah_terisi(): void
    {
        $admin = User::where('username', 'admin')->firstOrFail();

        $penghuniA = Penghuni::create([
            'nama_lengkap' => 'Calon A',
            'no_hp' => '081200000001',
            'asal_daerah' => 'Padang',
        ]);

        $penghuniB = Penghuni::create([
            'nama_lengkap' => 'Calon B',
            'no_hp' => '081200000002',
            'asal_daerah' => 'Medan',
        ]);

        $sewaA = Penyewaan::create([
            'id_penghuni' => $penghuniA->id_penghuni,
            'id_kamar' => 'K001',
            'tanggal_masuk' => now()->toDateString(),
            'status_sewa' => 'Pending',
            'metode_bayar_awal' => 'Transfer',
        ]);

        $sewaB = Penyewaan::create([
            'id_penghuni' => $penghuniB->id_penghuni,
            'id_kamar' => 'K001',
            'tanggal_masuk' => now()->toDateString(),
            'status_sewa' => 'Pending',
            'metode_bayar_awal' => 'Transfer',
        ]);

        $this->actingAs($admin)
            ->postJson("/admin/penyewaan/{$sewaA->id_sewa}/setujui")
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->assertSame('terisi', Kamar::find('K001')->status);
        $this->assertSame('Aktif', $sewaA->fresh()->status_sewa);

        $this->actingAs($admin)
            ->postJson("/admin/penyewaan/{$sewaB->id_sewa}/setujui")
            ->assertStatus(422)
            ->assertJson(['success' => false]);

        $this->assertSame('Pending', $sewaB->fresh()->status_sewa);
        $this->assertSame(1, Penyewaan::where('id_kamar', 'K001')->where('status_sewa', 'Aktif')->count());
    }
}
