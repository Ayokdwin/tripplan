<?php

namespace Tests\Feature;

use Database\Factories\UserFactory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class BerandaCariPerjalananTest extends TestCase
{
    use RefreshDatabase;

    public function test_beranda_form_mengarahkan_ke_route_perjalanan_preferensi(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('action="'.route('perjalanan.preferensi').'"', false);
    }

    public function test_pengguna_terautentikasi_dapat_mengakses_preferensi_dari_pencarian(): void
    {
        $user = UserFactory::new()->create();

        $response = $this->actingAs($user)->get(route('perjalanan.preferensi', [
            'kota' => 1,
            'tanggal_mulai' => now()->toDateString(),
            'durasi' => 3,
        ]));

        $response->assertOk();
    }

    public function test_isian_dari_beranda_mengisi_formulir_preferensi_setelah_login(): void
    {
        $this->travelTo('2026-12-13 10:00:00');
        $user = UserFactory::new()->create();
        $this->buatKotaDenganDestinasi('Bandung', 'Jawa Barat');
        $kotaTujuan = $this->buatKotaDenganDestinasi('Denpasar', 'Bali');
        $tujuan = route('perjalanan.preferensi', [
            'kota' => $kotaTujuan,
            'tanggal_mulai' => '2026-12-20',
            'durasi' => 5,
        ]);

        $this->get($tujuan)->assertRedirectToRoute('login');
        $this->get(route('login'))->assertOk();

        $this->followingRedirects()->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertOk()->assertViewIs('perjalanan.preferensi')->assertViewHas('awal', [
            'kota_id' => $kotaTujuan,
            'tanggal_mulai' => '2026-12-20',
            'jumlah_hari' => 5,
        ]);

        $this->assertAuthenticatedAs($user);
        $this->assertDatabaseCount('perjalanan', 0);
    }

    public function test_login_dari_halaman_terlindungi_lain_mengarahkan_ke_ringkasan(): void
    {
        $user = UserFactory::new()->create();

        $this->get(route('profil.edit'))->assertRedirectToRoute('login');

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirectToRoute('perjalanan.dashboard');
    }

    private function buatKotaDenganDestinasi(string $namaKota, string $provinsi): int
    {
        $kotaId = DB::table('kota')->insertGetId([
            'nama_kota' => $namaKota,
            'provinsi' => $provinsi,
            'latitude' => -8.6,
            'longitude' => 115.2,
        ]);

        DB::table('destinasi')->insert([
            'kota_id' => $kotaId,
            'nama' => 'Museum '.$namaKota,
            'kategori' => 'Budaya',
            'latitude' => -8.6,
            'longitude' => 115.2,
            'jam_buka' => '09:00:00',
            'jam_tutup' => '17:00:00',
            'durasi_kunjungan' => 60,
        ]);

        return $kotaId;
    }
}
